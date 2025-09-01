<?php
namespace App\Http\Controllers\Api;
use App\Helpers\AnalyticsHelper;
use App\Http\Controllers\Controller;
use App\Http\Repositories\Analytics;
use App\Http\Repositories\AnalyticsRepositoryInterface;
use App\Services\AnalyticsService;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Fluent;
use Illuminate\Validation\Rule;
use Str;


class SiteStatisticsController extends Controller
{
    public function generateReport(Request $request,Client $client, Analytics $analyticsrepository): \Illuminate\Http\JsonResponse
    {
//        $request->validate(['range' => ['required', 'in:1month,3months,6months,1year']]);

        $userName = Auth::user()->email;
        $cliId = $client->id;

        // Get the API data
        $callData = $analyticsrepository->allSiteStatistics($cliId);

        if ($callData == null) {
            $callData = 'No data found';
        }
        return response()->json([compact('cliId',  'userName',  'callData')]);
    }

    public function generateTrend(AnalyticsRepositoryInterface $analyticsRepo, Request $request, AnalyticsService $analyticsServ, Client $client, $graphType, $range): \Illuminate\Http\JsonResponse
    {
        validator(['range' => $range], [
            'range' => ['required', Rule::in(['1month', '3months', '6months', '1year'])],
        ])->validate();

        $userName = Auth::user()->email;
        $cliId = $client->id;

        // Clear existing statistics for the user
        $analyticsServ->clearExistingStatistics($userName);

        // Fetch and process site statistics - we are going to take a years worth regardless of the range .. as we want prepare result data for all range
        $analyticsRepo->fetchAndProcessSiteStatistics($cliId, '1year', $userName);

        // Get the range labels that match the graph range requested
        $dataRange = new Fluent();
        //Add month/3 month/6 month/1 year to the range

        // Generate range labels and details
        $dataRange->range1month = $this->processDataRange('1month', $graphType);
        $dataRange->range3month = $this->processDataRange('3months', $graphType);
        $dataRange->range6month = $this->processDataRange('6months', $graphType);
        $dataRange->range1year = $this->processDataRange('1year', $graphType);
        return response()->json([compact('cliId',  'userName', 'range', 'dataRange')]);
    }


    function processDataRange($rangeType, $graphType) {
        // Generate range labels and details
        $rangeDetails = AnalyticsHelper::generateRangeOffsets($rangeType);
        $rangeStart= $rangeDetails->rangeStart;
        $rangeEnd = $rangeDetails->rangeEnd;

        return AnalyticsHelper::generateData($graphType, $rangeStart, $rangeEnd, '1month');
    }


}

