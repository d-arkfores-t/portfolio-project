<?php

namespace App\Http\Clients;

use App\Exceptions\ApiException;
use Exception;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AnalyticsClient
{

    protected Http $client;
    protected $url;
//
//    /**
//     * Inject Gateway API url from library
//     *
//     */
    public function __construct()
    {
        // The URL of the external API endpoint
        $this->url = config('app.aws.Analytics_api');
        return $this;
    }
//
//    /**
//     * assigns client from container
//     *
//     * @param mixed $client
//     * @return instance
//     */
    public function setClient(mixed $client): static
    {
        $this->client = $client;
        return $this;
    }



    /**
     * Get the completion analysis for a site
     *
     * @param string $siteurl
     * @param int $rangestart
     * @param int $rangeend
     * @return \Illuminate\Http\Client\Response
     */
    public function requestCompletions($tenancyIdnumber)
    {
        $requestData = [
            'tenancyidnumber' => $tenancyIdnumber,
            'x-api-key' => config('app.aws.key'),
        ];

        $completionapi = $this->url . 'GetCompletions';
        try {
            // Make a POST request to the API endpoint
            $response = Http::get($completionapi, $requestData);

            // Check if the request was successful
            if ($response->successful()) {
                $respdata = $response->body();
                Log::info('Processing success data .' . $respdata);
                return $respdata;
            } else {
                // Handle errors
                throw new ApiException('Failed to send data', 500);
            }
        } catch (Exception $e) {
            // Handle exceptions
            $this->handleError();
        }
    }


    /**
     * Get the site analytics for a site
     *
     * @param string $siteurl
     * @param int $rangestart
     * @param int $rangeend
     * @return \Illuminate\Http\Client\Response
     */
    public function requestSiteStatistics($tenancyIdnumber)
    {
        $requestData = [
            'tenancyidnumber' => $tenancyIdnumber,
            'x-api-key' => config('app.aws.Access_key_id'),
        ];

        $statisticsapi = $this->url . 'GetSiteStatistics';
        try {
            // Make a POST request to the API endpoint
            Log::info('For tenancy ' . $tenancyIdnumber);
            $response = Http::get($statisticsapi, $requestData);
            Log::info('After making the call.' . $response);

            // Check if the request was successful
            if ($response->successful()) {
                // Get the response body as an array or object
                // Return the response data as JSON for demonstration purposes
                $respdata = $response->body();
                Log::info('Processing success data .' . $respdata);
                return $respdata;
            } else {
                // Handle errors
                throw new ApiException('Failed to send data', 500);
            }
        } catch (Exception $e) {
            // Handle exceptions
            $this->handleError();
        }
    }

    public function handleError()
    {
        // Handle errors
        return response()->json(['error' => 'Failed to send data'], 500);
    }
}
