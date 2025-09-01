<?php

namespace App\Http\Repositories;

use App\Http\Clients\DynodbClient;
use App\Models\Statistic;
use App\Services\AnalyticsService;
use Illuminate\Support\Facades\Http;
use App\Http\Clients\AnalyticsClient;
use Illuminate\Support\Facades\Log;


class Analytics implements AnalyticsRepositoryInterface
{
    protected AnalyticsClient $analyticsclient;
    protected DynodbClient $dynodbClient;

    public function __construct(AnalyticsClient $analyticsclient, DynodbClient $dynodbClient)
    {
        $this->analyticsclient = $analyticsclient;
        $this->dynodbClient = $dynodbClient;
    }

    public function allCompletions($tenancyid) {
        return $this->analyticsclient->requestCompletions($tenancyid);
    }

    public function allSiteStatistics($tenancyid) {
        $retdata = $this->analyticsclient->requestSiteStatistics($tenancyid);
        return $retdata;
    }

    protected function buildFindSiteStatisticsDynamoQuery(string $cliName): array
    {
        return [
            'Key' => [
                'tenancyidnumber' => [
                    'S' => $cliName,
                ],
            ],
        ];
    }

    public function fetchAndProcessSiteStatistics(string $cliName, string $range, string $userName): array
    {
        $findSiteStatistics = $this->buildFindSiteStatisticsDynamoQuery($cliName);
        $statsTbl = config('app.aws.Analytics_tableset') . '_lms_instance_analytics';
        $queryResult = $this->dynodbClient->queryRanged($statsTbl, $findSiteStatistics, $range);
        return Statistic::processQueryItems($queryResult['Items'], $userName);
    }

    public function find($id) {
        // TODO Not currently implemented
    }

    public function create(array $data) {
        // TODO Not currently implemented
    }

    public function update($id, array $data) {
        // TODO Not currently implemented
    }

    public function delete($id) {
        // TODO Not currently implemented
    }
}
