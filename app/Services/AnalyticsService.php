<?php

namespace App\Services;

use App\Http\Clients\DynodbClient;
use App\Models\Statistic;
use JetBrains\PhpStorm\ArrayShape;

class AnalyticsService
{
    public function clearExistingStatistics($userName): void
    {
        Statistic::clearTable($userName);
    }
}
