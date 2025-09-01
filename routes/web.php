<?php

use App\Http\Controllers\ScormConnectorController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\SiteStatisticsController;
use App\Http\Controllers\AnalyticsLaunchController;
use App\Http\Controllers\SiteStatisticsTrendController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::middleware('domain_whitelist')
    ->get('assets/courses/{course}/{assetPath?}', [ScormConnectorController::class, 'getAsset'])
    ->where('assetPath', '(.*)');

Route::middleware('domain_whitelist')
    ->get('scorm/receiver/courses/{course}/{coursePath?}', [ScormConnectorController::class, 'getReceiver'])
    ->where('coursePath', '(.*)');

Route::middleware('domain_whitelist')
    ->get('scorm/finish.html', fn() => view('Scorm.return'));

Route::get('archive/scorm/client/{client}/connectors/{connector}/courses/{course}', [ScormConnectorController::class, 'downloadConnectorArchive']);
Route::get('archive/scorm-template/bundle/{bundle}', [ScormConnectorController::class, 'downloadBundleTemplateArchives']);

Route::group(['middleware' => ['auth:sanctum']], function () {
    Route::get('analytics', [AnalyticsLaunchController::class, 'showForm'])->name('analytics.analyticslaunchget');
    Route::post('analytics', [AnalyticsLaunchController::class, 'processForm'])->name('analytics.analyticslaunchpost');
    Route::get('analytics-form', [AnalyticsController::class, 'showForm'])->name('analytics.form');
    Route::post('analytics-form', [AnalyticsController::class, 'generateReport'])->name('analytics.report');
    Route::get('site-statistics', [SiteStatisticsController::class, 'showForm'])->name('site_statistics.form');
    Route::post('site-statistics', [SiteStatisticsController::class, 'generateReport'])->name('site_statistics.report');
    Route::get('graph_stats_trends', [SiteStatisticsTrendController::class, 'showForm'])->name('site_statistics-trend.report');
});

Route::get('{all}', function () {
    return view('welcome');
})->where('all', '^((?!api).)*');






