<?php

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\Client;
use Illuminate\Http\Request;
use App\Models\Participation;
use App\Models\Completion;
use App\Http\Clients\DynodbClient;
use App\Http\Repositories\Analytics;
use App\Http\Clients\AnalyticsClient as AnalyticsClient;
use Illuminate\Support\Facades\Auth;


class AnalyticsController extends Controller
{

    public function generateReport(Request $request,Analytics $analyticsrepository, AnalyticsClient $analyticsclient, Client $client)
    {
        $cliname = $client->id;

        // Get the API data
        $calldata = $analyticsrepository->allCompletions($cliname);

        return response()->json([
            compact('calldata')]);
    }
}
