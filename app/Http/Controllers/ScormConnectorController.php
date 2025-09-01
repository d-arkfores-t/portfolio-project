<?php

namespace App\Http\Controllers;

use App\Contracts\TempFileInterface;
use App\Enums\ConnectorTypeEnum;
use App\Enums\ScormConnectorFormatEnum;
use App\Events\CourseAccessedEvent;
use App\Exceptions\ApiException;
use App\Helpers\UtilityHelper;
use App\Http\Requests\ConnectorRequest;
use App\Http\Requests\GetScormReceiverRequest;
use App\Models\Bundle;
use App\Models\Client;
use App\Models\Connector;
use App\Models\Course;
use App\Models\Licence;
use App\Models\OrderItem;
use App\Services\Archives\ArchiveHelper;
use App\Services\ConnectorService;
use App\Services\Scorm\ConnectorArchiveService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

//TODO: Separate out connector and archive services into separate controllers
class ScormConnectorController extends Controller
{
    protected ConnectorService $scormService;
    protected ConnectorArchiveService $scormArchiveService;
    protected ArchiveHelper $archiveHelper;

    public function __construct(ConnectorService $scormService, ConnectorArchiveService $scormArchiveService, ArchiveHelper $archiveHelper)
    {
        $this->scormService = $scormService;
        $this->scormArchiveService = $scormArchiveService;
        $this->archiveHelper = $archiveHelper;
    }

    public function index(Request $request): JsonResponse
    {
        $inputs = $request->validate([
            'type' => ['sometimes', Rule::in(ConnectorTypeEnum::values())]
        ], $request->query());

        $data = $this->getConnectorsList($inputs);

        return response()->json($data);
    }

    public function show(Connector $connector): JsonResponse
    {
        return response()->json($this->scormService->getConnector($connector->id));
    }

    public function update(Request $request, Connector $connector): Response
    {
        $inputs = $request->validate([
            'name' => 'sometimes|string|max:100',
            'suspended' => 'sometimes|boolean',
            'order_item_ids' => 'sometimes|array|exists:order_item,id',
        ]);

        DB::beginTransaction();
        try {
            $updated = $this->scormService->updateConnector($connector->id, $inputs);

            $this->linkOrderItems(
                $connector,
                collect($inputs['order_item_ids'])
            );
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }

        DB::commit();

        if ($updated) {
            return response()->noContent();
        }

        throw new ApiException('Failed to update connector', 500);
    }

    public function store(ConnectorRequest $request): JsonResponse
    {
        $inputs = $request->safe()->collect();

        DB::beginTransaction();
        try {
            $connector = $this->scormService->createConnector($inputs);

            $this->linkOrderItems(
                $connector,
                collect($inputs->get('order_item_ids'))
            );
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }

        DB::commit();

        return response()->json($connector, 201);
    }

    public function getConnectorOrderItems(Connector $connector): JsonResponse
    {
        return response()->json($this->scormService->getConnectorOrderItems($connector->id));
    }

    public function getScormPackageNames(): JsonResponse
    {
        return response()->json($this->scormService->getScormPackages());
    }

    /**
     * Get the SCORM asset for a course
     *
     * @param Request $request
     * @param Course $course
     * @param string|null $assetPath
     * @return Response|BinaryFileResponse
     */
    public function getAsset(Request $request, Course $course, string $assetPath = null): Response|BinaryFileResponse
    {
        $licenced = $this->scormService->authenticateCourseEntryFile(
            $course,
            $assetPath,
            $request->input('token'),
            $request->input('enrollID')
        );

        //Only dispatch event when the entry file is accessed
        //If $licenced is truthy, but not licence instance then it's a client-admin bypassing licencing, so we don't want to log the event
        if ($licenced instanceof Licence) {
            CourseAccessedEvent::dispatch(
                $course,
                null,
                [
                    'user_id' => $request->input('enrollID'),
                    'course_name' => $course->name,
                    'order_item_id' => $licenced->orderItem->id,
                    'client_id' => $licenced->orderItem->client_id,
                ]
            );
        }

        $assetPath = $this->scormService->getScormAssetPath($course, $assetPath);

        if (!File::exists($assetPath)) {
            return response()->noContent(404);
        }

        $headers = $this->scormService->createHeadersForScormAsset($assetPath);

        return response()->file($assetPath, $headers);
    }

    public function getReceiver(GetScormReceiverRequest $request, Course $course, string $coursePath = null): Response
    {
        $params = collect($request->validated());

        if (!empty($coursePath) && !empty($params)) {
            $query = $request->getQueryString();
            $coursePath = "$coursePath?$query";

            $coursePath = $this->scormService->GetReceiverContents(
                $course->id,
                $params->get('org'),
                $params->get('lessonID'),
                $params->get('enrollID'),
                $coursePath
            );

            return response($coursePath, 200, [
                'Content-Type' => 'text/html'
            ]);
        }

        throw new ApiException('Invalid course path', 400);
    }

    public function getScormPackageModules(string $baseDirectory): JsonResponse
    {
        return response()->json($this->scormService->getModuleNamesForScormPath($baseDirectory));
    }

    /**
     * Download a ZIP file containing the SCORM connector archives for a course
     *
     * @param Request $request
     * @param Client $client
     * @param OrderItem $orderItem
     * @param Course $course
     * @return BinaryFileResponse
     * @throws Exception
     */
    public function downloadConnectorArchive(Request $request, Client $client, Connector $connector, Course $course): BinaryFileResponse
    {
        $request->validate([
            'format' => [
                'required',
                Rule::in(ScormConnectorFormatEnum::values())
            ]
        ]);

        $connectorFormat = ScormConnectorFormatEnum::From($request->input('format'));

        $tempZipFile = $this->createZipFile($course, $connector->id, $client, $connectorFormat);

        return $this->prepareDownloadResponse($tempZipFile, Str::slug($course->name));
    }

    public function downloadBundleTemplateArchives(Request $request, Bundle $bundle): BinaryFileResponse
    {
        $request->validate([
            'format' => [
                'required',
                Rule::in(ScormConnectorFormatEnum::values())
            ]
        ]);

        $connectorFormat = ScormConnectorFormatEnum::From($request->input('format'));

        $archives = collect();
        $bundle->courses()->each(function ($course) use ($connectorFormat, $archives, $bundle) {
            $archives->add(
                $this->createZipFile($course, $bundle->id, null, $connectorFormat)
            );
        });
        $parentZipFile = $this->archiveHelper->wrapFilesInArchive($archives);

        return $this->prepareDownloadResponse($parentZipFile, Str::slug($bundle->name));
    }

    protected function linkOrderItems(Connector $connector, Collection $orderItemIds): array
    {
        $this->scormService->checkConnectorOrderItems($connector, $orderItemIds);
        return $connector->orderItems()->sync($orderItemIds);
    }

    protected function getConnectorsList(array $inputs): Collection
    {
        if (UtilityHelper::keyNotEmpty('type', $inputs)) {
            $type = ConnectorTypeEnum::from($inputs['type']);
            return $this->scormService->getConnectorsByType($type);
        } else {
            return $this->scormService->getConnectors();
        }
    }

    /**
     * Create a ZIP file
     *
     * @param Course $course
     * @param int $identifier
     * @param Client|null $client
     * @param ScormConnectorFormatEnum $connectorFormat
     * @return TempFileInterface
     * @throws Exception
     */
    private function createZipFile(Course $course, int $identifier, ?Client $client = null, ScormConnectorFormatEnum $connectorFormat = ScormConnectorFormatEnum::INDIVIDUAL): TempFileInterface
    {
        try {
            $this->scormArchiveService
                ->setClient($client)
                ->setCourse($course)
                ->setIdentifier($identifier);

            switch ($connectorFormat) {
                case ScormConnectorFormatEnum::INDIVIDUAL:
                    return $this->scormArchiveService->createIndividualArchives();
                case ScormConnectorFormatEnum::COMBINED:
                    return $this->scormArchiveService->createCombinedArchive();
            }

        } catch (Exception $e) {
            $this->handleArchiveException($e);
        }

        throw new Exception('Failed to create ZIP file', 500);
    }

    /**
     * Handle exception during ZIP file creation
     *
     * TODO: Consider refactoring this into a general-use helper
     *
     * @param Exception $e
     * @throws Exception
     */
    private function handleArchiveException(Exception $e): void
    {
        if (app()->environment('production')) {
            throw new Exception('Failed to create ZIP file', 500);
        } else {
            throw $e;
        }
    }

    /**
     * Prepare the download response
     *
     * @param TempFileInterface $tempZipFile
     * @param string $filename
     * @return BinaryFileResponse
     */
    private function prepareDownloadResponse(TempFileInterface $tempZipFile, string $filename): BinaryFileResponse
    {
        $fileType = $tempZipFile->getFileType();

        // Return the ZIP file as a download
        return response()
            ->download($tempZipFile->getFilePath(), "$filename.$fileType")
            ->deleteFileAfterSend();
    }
}
