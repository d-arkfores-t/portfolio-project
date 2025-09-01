<?php

namespace App\Factories;

use Antoineaugusti\EasyPHPCharts\Chart;

class EasyPhpChartFactory
{
    public function makeBarChart(string $elementId): Chart
    {
        return new Chart('bar', $elementId);
    }
}
