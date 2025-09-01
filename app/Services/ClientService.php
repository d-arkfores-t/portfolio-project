<?php

namespace App\Services;

use App\Exceptions\ApiException;
use App\Helpers\FormatHelper;
use App\Http\Repositories\Ecommerce;
use App\Models\Client;
use Exception;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ClientService
{
    protected Client $clientModel;
    protected Ecommerce $ecommerceRepo;

    public function __construct(Ecommerce $ecomRepo)
    {
        $this->ecommerceRepo = $ecomRepo;
    }

    public function get(string $clientId): Client|null
    {
        return Client::with('platforms')->find($clientId);
    }

    public function getAll(): \Illuminate\Database\Eloquent\Collection
    {
        return Client::with('platforms')->get();
    }

    /**
     * @param Collection $attrs
     * @return Client
     * @throws Exception
     */
    public function store(Collection $attrs): Client
    {
        DB::beginTransaction();
        try {
            $client = Client::make($attrs->all());
            $client->id = $attrs->get('id');
            $client->save();

            if ($attrs->get('platform_web_address')) {
                //Bootstrap platform for client
                $this->storePlatform($client, $attrs);
            }
        } catch (Exception $exception) {
            DB::rollBack();
            throw $exception;
        }
        DB::commit();
        return $client;
    }

    /**
     * Register client with Ecommerce platform, then store
     *
     * @param Collection $attrs
     * @return Client
     * @throws ApiException
     */
    public function register(Collection $attrs): Client
    {
        $userDetails = $this->ecommerceRepo->getUserDetailsByEmail($attrs->get('email'));
        if (!empty($userDetails)) {
            $userId = $userDetails->get('id');
        } else {
            $userId = $this->ecommerceRepo->createUser($attrs);
        }

        if (!empty($userId)) {
            //Convert to DB supported format
            $dbDate = FormatHelper::stringToSqlDate($attrs->get('created_at'));
            $attrs->put('id', $userId);
            $attrs->put('created_at', $dbDate);

            return $this->store($attrs);
        } else {
            throw new ApiException('Could not register the client.', 500);
        }

    }

    /**
     * Conditionally creates a Platform for the client
     *
     * @param Client $client
     * @param Collection $inputs
     * @return int|mixed
     */
    protected function storePlatform(Client $client, Collection $inputs): mixed
    {
        //Create platform & return its ID field.
        return $client
            ->platforms()
            ->create([
                'name' => $inputs->get('name') . ' Platform',
                'web_address' => $inputs->get('platform_web_address'),
            ])
            ->id;
    }

    /**
     * @return Client
     */
    public function getClientModel(): Client
    {
        return $this->clientModel;
    }

    /**
     * @param Client $clientModel
     * @return ClientService
     */
    public function setClientModel(Client $clientModel): static
    {
        $this->clientModel = $clientModel;
        return $this;
    }

    public function loadClientModel(string $id): static
    {
        $this->setClientModel(Client::find($id));
        return $this;
    }
}
