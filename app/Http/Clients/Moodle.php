<?php

namespace App\Http\Clients;

use App\Exceptions\ApiException;
use App\Helpers\UtilityHelper;
use Exception;
use Illuminate\Support\Facades\App;
use MoodleRest;

class Moodle
{
    protected MoodleRest $client;

    /**
     * Inject Moodle API client from library
     *
     * @param MoodleRestClient $client
     */
    public function __construct(MoodleRest $client)
    {
        $this->setClient($client);
        return $this;
    }

    /**
     * Set common config for the api-client
     *
     * Custom required config can be added by calling getClient and setting additional config directly
     *
     * @return void
     */
    public function configureClient($domain = null, $token = null): void
    {
        $domain = $domain ?? config('services.multi-tenant-lms.domain');
        $token = $token ?? config('services.multi-tenant-lms.secret');

        if (!empty($domain)) {
            $this->setDomain($domain);
        }

        if (!empty($token)) {
            $this->setToken($token);
        }
    }

    /**
     * Simple factory to help with easy config
     *
     * @return mixed
     */
    public static function new(): Moodle
    {
        return App::make(static::class);
    }

    /**
     * Request wrapper for GET requests
     *
     * @param string $endpoint
     * @param array|null $parameters
     * @return string|array
     * @throws Exception
     */
    public function get(string $endpoint,  array $parameters = null): string|array
    {
        return $this->request($endpoint, $parameters);
    }

    /**
     * Request wrapper for POST requests
     *
     * @param string $endpoint
     * @param array|null $parameters
     * @return string|array
     * @throws Exception
     */
    public function set(string $endpoint, array $parameters = null): string|array
    {
        return $this->request($endpoint, $parameters, MoodleRest::METHOD_POST);
    }

    /**
     * Request wrapper method
     *
     * TODO: Set up custom error handling
     *
     * @param string $endpoint
     * @param array $parameters
     * @param string $method
     * @return string|array
     * @throws Exception
     */
    public function request(string $endpoint, array $parameters, string $method = MoodleRest::METHOD_GET): string|array
    {
        $response = $this->getRawClient()->request($endpoint, $parameters, $method);

        if (UtilityHelper::keyNotEmpty('errorcode', $response)) {

            $errorMsg = UtilityHelper::keyNotEmpty('message', $response) ? $response['message'] : $response['errorcode'];
            $platform = $this->getRawClient()->getServerAddress();

            if (str_contains($errorMsg, 'Course not found.')) {
                throw new ApiException('Course not found on platform: ' . $platform, 404);
            }
            throw new ApiException($errorMsg . ' on platform: ' . $platform, 500);

        } elseif (!isset($response)) {
            throw new ApiException(
                'Moodle did not respond on platform: ' . $this->getRawClient()->getServerAddress(),
                500
            );
        }

        return $response;
    }

    /**
     * Sets the auth token for MoodleRest API
     *
     * @param string $token
     * @return $this
     */
    public function setToken(string $token): static
    {
        $this->getRawClient()->setToken($token);
        return $this;
    }

    /**
     * Set the API base URL
     *
     * @param string $domain
     * @return $this
     */
    public function setDomain(string $domain): static
    {
        $this->getRawClient()->setServerAddress($domain);
        return $this;
    }

    /**
     * assigns client from container
     *
     * Also inits common config items with 'configureClient'
     *
     * @param mixed $client
     * @return Moodle
     */
    public function setClient(mixed $client): static
    {
        $this->client = $client;
        $this->configureClient();
        return $this;
    }

    /**
     * @return mixed
     */
    public function getRawClient(): MoodleRest
    {
        return $this->client;
    }
}
