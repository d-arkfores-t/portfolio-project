<?php

namespace App\Services;

use App\Enums\ConnectorTypeEnum;
use App\Enums\LicenceTypeEnum;
use App\Enums\OrderItemTypeEnum;
use App\Events\OrderItemCreatedEvent;
use App\Events\UserLicencesAddedEvent;
use App\Exceptions\ApiException;
use App\Helpers\FormatHelper;
use App\Helpers\UtilityHelper;
use App\Models\Client;
use App\Models\Connector;
use App\Models\OrderItem;
use App\Models\Platform;
use Exception;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;

class OrderItemService
{
    protected OrderItem $orderItem;
    protected CourseService $courseService;

    public function __construct(OrderItem $orderItem, CourseService $courseService)
    {
        $this->orderItem = $orderItem;
        $this->courseService = $courseService;
    }

    public function get(): Model
    {
        return $this->orderItem->getWithRelations();
    }

    public function getAll(): Collection
    {
        return $this->orderItem->getAllWithRelations();
    }

    public function update(int $orderItemId, Collection $attrs): OrderItem
    {
        DB::beginTransaction();
        try {
            $orderItem = $this->orderItem->findOrFail($orderItemId);
            $orderItemCourseIds = $orderItem->courses()->pluck('id');
            $startDate = $attrs->get('contract_start_date');
            $connectorIds = collect($attrs->get('connector_ids'));
            $attrs->forget('connector_ids');

            if (!empty($startDate)) {
                $attrs->put('contract_start_date', FormatHelper::stringToSqlDate($startDate));
            }

            //Check if order-item is a pre-defined bundle order-item
            if ($orderItem->bundle_id !== null) {
                //Throws exception if connectors are not related to Order's library
                $this->crosscheckConnectorsAndOrder($orderItem, $connectorIds);
            } else {
                //Throws exception if connectors are not related to Order's courses
                $this->crossCheckConnectorsAndOrderCourses($orderItemCourseIds, $connectorIds);
            }

            $orderItem->connectors()->sync($connectorIds);

            $orderItem->update($attrs->all());

            if ($attrs->has('contract_start_date')) {
                $this->updateLicenceDates($orderItem, $startDate);
            }
        } catch (Exception $exception) {
            DB::rollBack();
            throw new ApiException($exception->getMessage());
        }
        DB::commit();

        return $orderItem;
    }

    /**
     * Stores the OrderItem and related resources that are defined with it
     *
     * @throws ApiException
     */
    public function store(Collection $attrs): OrderItem
    {
        Event::fake();

        //Find order-item-type from request format, then set that type to order-item
        $orderItemType = $this->getOrderItemType($attrs);

        $orderItem = $this->storeResources($attrs, $orderItemType);

        //Dispatch created event to handle further processing
        OrderItemCreatedEvent::dispatch($orderItem);

        return $orderItem;
    }

    protected function crossCheckConnectorsAndOrderCourses(Collection $courseIds, Collection $connectorIds): void
    {
        $connectorCourses = Connector::getConnectorsRelatedCourses($connectorIds);

        $diff = $connectorCourses->diff($courseIds);
        $duplicates = $connectorCourses->duplicates();

        if ($diff->isNotEmpty()) {
            throw new ApiException(
                "Connectors can only be added if they correspond to the Order-item’s Courses. Please Review your selection.",
                Response::HTTP_BAD_REQUEST
            );
        }
        if ($duplicates->isNotEmpty()) {
            throw new ApiException(
                'Duplicate course connectors detected. Please choose connectors that each relate to a unique course.',
                Response::HTTP_BAD_REQUEST
            );
        }
    }

    protected function crosscheckConnectorsAndOrder(OrderItem $orderItem, Collection $connectorIds): void
    {
        // Load connectors from their IDs
        $connectors = Connector::whereIn('id', $connectorIds)->get();
        $bundleId = $orderItem->bundle_id;
        $licenceType = LicenceTypeEnum::from($orderItem->licences()->first()->type);

        // Compare each connector's bundle_id
        $connectors->each(function ($connector) use ($bundleId, $licenceType) {
            $connectorType = ConnectorTypeEnum::from($connector->type);

            if ($connector->bundle_id !== $bundleId) {
                throw new ApiException(
                    "Pre-defined Connectors can only be added if they correspond to the Order-item’s Bundle (The Order-item must be of 'Pre-defined Bundle' type). Please Review your selection.",
                    Response::HTTP_BAD_REQUEST
                );
            }
            if ($licenceType === LicenceTypeEnum::ACCESS && $connectorType === ConnectorTypeEnum::PREDEFINED) {
                throw new ApiException(
                    "Connectors for 'Access' licenced Order-items must be of 'Custom' type. Please Review your selection.",
                    Response::HTTP_BAD_REQUEST
                );
            }
        });
    }

    /**
     * Conditionally stores OrderItem and related entities in model
     *
     * @param Collection $attrs
     * @param OrderItemTypeEnum $orderItemType
     * @return OrderItem
     * @throws ApiException|Exception
     */
    protected function storeResources(Collection $attrs, OrderItemTypeEnum $orderItemType): OrderItem
    {
        $courses = $this->getCoursesToStore($attrs);
        $startDate = $attrs->get('contract_start_date');

        $this->includeContractEndDate($attrs, $startDate);

        //Start DB transaction to group all CRUDs, enabling easy rollback
        DB::beginTransaction();
        try {
            //Persist Order Item
            $attrs->put('contract_start_date', FormatHelper::stringToSqlDate($startDate));
            $orderItem = OrderItem::create($attrs->all());

            //TODO: Split these into separate request methods now that the Vue-forms are separated
            switch ($orderItemType) {
                case OrderItemTypeEnum::PLATFORM:
                    $this->processPlatform($attrs);
                    break;
                case OrderItemTypeEnum::COURSE:
                    $this->linkRelations($orderItem, $courses);
                    break;
                case OrderItemTypeEnum::BUNDLE:
                    $this->linkRelations($orderItem, $courses);
                    $this->linkPreDefinedConnector($orderItem);
                    break;
            }

            //Create user licences attached to order-item
            $this->storeLicences($orderItem, $attrs);

        } catch (Exception $exception) {
            //Exception means possibility of malformed data. Rollback and propagate exception
            DB::rollBack();
            throw $exception;
        }

        //CRUDs completed without error, commit changes to DB
        DB::commit();


        return $orderItem;
    }

    /**
     * If orderItemType is a bundle, link the order item to a predefined connector automatically
     * to avoid extra manual steps, as this will almost always be needed.
     *
     * @param  OrderItem  $orderItem
     * @return void
     */
    protected function linkPreDefinedConnector(OrderItem $orderItem): void
    {
        $clientId = $orderItem->client_id;
        $bundleId = $orderItem->bundle_id;

        // Check for existing connectors
        $connector = Connector::where('client_id', $clientId)
            ->where('bundle_id', $bundleId)
            ->first();

        if (empty($connector)) {
            // Create a new connector
            $connector = Connector::create([
                'client_id' => $clientId,
                'bundle_id' => $bundleId,
                'name' => $orderItem->client->name . ' - ' . $orderItem->bundle->name,
                'type' => ConnectorTypeEnum::PREDEFINED->value,
            ]);
        }

        // Link order item to the connector
        $orderItem->connectors()->attach($connector);
    }

    protected function includeContractEndDate(Collection $attrs, string $startDate): void
    {
        if ($attrs->get('licence_type') === LicenceTypeEnum::BUNDLE->value) {
            $endDate = $attrs->get('contract_end_date');

            if (empty($endDate)) {
                $endDate = UtilityHelper::addYearToDateString($startDate);
            }

            $attrs->put('contract_end_date', $endDate);
        }
    }

    protected function getCoursesToStore(Collection $attrs): Collection
    {
        //If order type is a connector, fetch courses from connector
        if (!empty($attrs->get('connector_ids'))) {
            $connectorIds = collect($attrs->get('connector_ids'));
            $courses = Connector::getConnectorsRelatedCourses($connectorIds);
        } elseif (!empty($attrs->get('bundle_id'))) {
            $courses = collect();
        } else {
            $courses = collect($attrs->get('courses'));
        }

        return $courses;
    }

    protected function updateLicenceDates(OrderItem $orderItem, string $startDate): void
    {
        $endDate = UtilityHelper::addYearToDateString($startDate);

        $orderItem->licences->each(function ($licence) use ($startDate, $endDate) {
            $licence->start_date = FormatHelper::stringToSqlDate($startDate);

            if ($licence->type === LicenceTypeEnum::BUNDLE->value) {
                $licence->end_date = FormatHelper::stringToSqlDate($endDate);
            }

            $licence->save();
        });
    }

    protected function linkRelations(OrderItem $orderItem, Collection $courses): void
    {
        if ($courses->isNotEmpty()) {
            $orderItem->linkCourses($courses);
        }
    }

    /**
     * Decides the order type depending on what's sent
     *
     * @param Collection $inputs
     * @return OrderItemTypeEnum
     */
    protected function getOrderItemType(Collection $inputs): OrderItemTypeEnum
    {
        $courses = $inputs->get('courses');

        if (!empty($inputs->get('bundle_id'))) {
            //Course bundle purchase
        $orderItemType =  OrderItemTypeEnum::BUNDLE;
        } elseif (!empty($inputs->get('platform'))) {
            //Platform purchase
            $orderItemType =  OrderItemTypeEnum::PLATFORM;
        } elseif (is_array($courses) && count($courses) > 0) {
            //Single course purchase
            $orderItemType = OrderItemTypeEnum::COURSE;
        } else {
            throw new ApiException(
                'Order type not recognized. Please review your request.',
                Response::HTTP_BAD_REQUEST
            );
        }

        $inputs->put('order_item_type', $orderItemType->value);

        return $orderItemType;
    }

    /**
     * Configures licences for the OrderItem
     *
     * @param OrderItem $orderItem
     * @param Collection $inputs
     * @return void
     */
    protected function storeLicences(OrderItem $orderItem, Collection $inputs): void
    {
        $licencesCount = $inputs->get('total_licences');
        $licenceType = $inputs->get('licence_type');
        $licenceRows = [];

        for ($i = 0; $i < $licencesCount; $i++) {
            $startDate = FormatHelper::stringToSqlDate($inputs->get('contract_start_date'));
            $licence = $orderItem->licences()->make()
                ->setAttribute('type', $licenceType)
                ->setAttribute('start_date', $startDate);

            if ($licenceType === LicenceTypeEnum::BUNDLE->value) {
                $endDate = FormatHelper::stringToSqlDate($inputs->get('contract_end_date'));
                $licence->setAttribute('end_date', $endDate);
            }

            $licence->save();
        }

        //Insert multiple licences to DB
        $licences = $orderItem->licences()->createMany($licenceRows);
        //Fire Event for licences
        UserLicencesAddedEvent::dispatch($licences, $orderItem);
    }

    /**
     * Conditionally creates a Platform for the client
     *
     * @param Collection $attrs
     * @return int|null
     */
    protected function processPlatform(Collection $attrs): int|null
    {
        $client = Client::find($attrs->get('client_id'));

        //If request submits platform info
        if (!empty($attrs->get('platform'))) {
            //Check no platforms exist
            if (!empty($client->platforms->all())) {
                $platform = $client->platforms->first();

                //Update platform with new info if exists
                $platform->update([
                    'name' => $attrs->get('platform_name'),
                    'web_address' => $attrs->get('platform_web_address')
                ]);
            } else {
                //Create platform & return its ID field.
                $this->storeRelatedPlatforms($attrs);
            }

            //Update client with tier info
            //TODO: Move to ClientService class & Client model
            $client->update(['tier' => $attrs->get('platform')]);
        }

        return null;
    }

    protected function storeRelatedPlatforms(Collection $attrs)
    {
        $name = $attrs->get('platform_name') ?? 'Platform ' . today()->toString();
        $defaultHost = FormatHelper::getHttpsBaseUrlFromUrl(config('services.multi-tenant-lms.domain'));

        return Platform::create([
            'client_id' => $attrs->get('client_id'),
            'web_address' => $attrs->get('platform_web_address', $defaultHost),
            'name' => $name,
        ])->id;
    }

    public function getOrderItem(): OrderItem
    {
        return $this->orderItem;
    }

    public function setOrderItem(OrderItem $orderItem): OrderItemService
    {
        $this->orderItem = $orderItem;
        return $this;
    }
}
