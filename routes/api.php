<?php

use App\Http\Controllers\Api\AnalyticsController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ClientController;
use App\Http\Controllers\Api\CourseController;
use App\Http\Controllers\Api\ExemptClientEmailAddressController;
use App\Http\Controllers\Api\LicenceController;
use App\Http\Controllers\Api\OrderItemController;
use App\Http\Controllers\Api\RegisterController;
use App\Http\Controllers\Api\BundleController;
use App\Http\Controllers\Api\CourseTypeController;
use App\Http\Controllers\Api\SiteStatisticsController;
use App\Http\Controllers\Api\UserCourseProgressController;
use App\Http\Controllers\DataVisController;
use App\Http\Controllers\ScormConnectorController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/
Route::post('login', [AuthController::class, 'login']);

Route::group(['middleware' => ['auth:sanctum']], function () {
    Route::get('login/check', [AuthController::class, 'check']);
    Route::post('logout', [AuthController::class, 'logout']);
    Route::get('user', [AuthController::class, 'user']);
    Route::post('user/register', [RegisterController::class, 'register']);
});

/*
|--------------------------------------------------------------------------
| SCORM Connector Routes
|--------------------------------------------------------------------------
*/
Route::group(['middleware' => ['auth:sanctum']], function () {
    Route::get('connectors/{connector}/order-items', [ScormConnectorController::class, 'getConnectorOrderItems']);
    Route::apiResource('connectors', ScormConnectorController::class)
        ->except('destroy');
    Route::get('courses/scorm-packages', [ScormConnectorController::class, 'getScormPackageNames']);
});
Route::post('client/{client}/bundle/{bundle}/token', [LicenceController::class, 'createLmsBundleConnectorToken']);
Route::post('connectors/{connector}/custom/token', [LicenceController::class, 'createCustomScormConnectorToken']);
Route::get('courses/scorm-modules/{coursePath}', [ScormConnectorController::class, 'getScormPackageModules'])
    ->where('coursePath', '(.*)');

/*
|--------------------------------------------------------------------------
| Course & Library Routes
|--------------------------------------------------------------------------
*/
Route::get('courses/bundles', [BundleController::class, 'index']);
Route::get('courses/types', [CourseTypeController::class, 'index']);

Route::group(['middleware' => ['auth:sanctum']], function () {
    Route::apiResource('courses', CourseController::class)->only(['store', 'update', 'show', 'index']);
});

/*
|--------------------------------------------------------------------------
| Client Routes
|--------------------------------------------------------------------------
*/
Route::group(['middleware' => ['auth:sanctum']], function () {
    Route::apiResource('clients', ClientController::class)->only(['store', 'index', 'show']);
    Route::get('clients/{client}/courses', [ClientController::class, 'showClientCourses']);
    Route::get('clients/{client}/courses/{course}/platform-users', [UserCourseProgressController::class, 'showClientCoursePlatformUsers']);
    Route::get('clients/{client}/order-items', [ClientController::class, 'showClientOrders']);
    Route::get('clients/{client}/connectors', [ClientController::class, 'showClientConnectors']);
});

/*
|--------------------------------------------------------------------------
| Analytics Routes
|--------------------------------------------------------------------------
*/
Route::group(['middleware' => ['auth:sanctum']], function () {
    Route::get('clients/{client}/analytics/site', [SiteStatisticsController::class, 'generateReport']);
    Route::get('clients/{client}/analytics/{graphType}/range/{range}', [SiteStatisticsController::class, 'generateTrend']);
    Route::get('clients/{client}/analytics/completions', [AnalyticsController::class, 'generateReport']);
});

/*
|--------------------------------------------------------------------------
| User Progress Routes
|--------------------------------------------------------------------------
*/
Route::apiResource('user-progress/clients/{client}/courses', UserCourseProgressController::class)
    ->only(['show', 'update']);
Route::group(['middleware' => ['auth:sanctum']], function () {
    Route::delete('user-progress/clients/{client}/courses/{course}', [UserCourseProgressController::class, 'destroy']);
});

/*
|--------------------------------------------------------------------------
| Exempt Client Email Address Routes
|--------------------------------------------------------------------------
*/
Route::group(['middleware' => ['auth:sanctum']], function () {
    Route::apiResource('clients/{client}/exempt-email-address', ExemptClientEmailAddressController::class)
        ->only(['index', 'store', 'destroy']);
    Route::post('clients/{client}/exempt-email-address/bulk', [ExemptClientEmailAddressController::class, 'destroyBulk']);
});

/*
|--------------------------------------------------------------------------
| Order & Licence Routes
|--------------------------------------------------------------------------
*/
Route::group(['middleware' => ['auth:sanctum']], function () {
    Route::apiResource('orders/items', OrderItemController::class)->except(['destroy']);
    Route::apiResource('orders/items/{order_item}/licences', LicenceController::class)
        ->only(['index', 'update', 'destroy']);
    Route::post('licences/{licence}/reset', [LicenceController::class, 'reset']);
});

Route::group(['middleware' => ['api_key']], function () {
    Route::apiResource('orders/items/{order_item}/licences', LicenceController::class)
        ->only(['index', 'update', 'destroy']);
    Route::post('orders/items/{order_item}/licences/activate', [LicenceController::class, 'activate'])->name('licences.activate');
    Route::get('orders/items/{order_item}/licences/overview', [LicenceController::class, 'overview'])->name('licences.overview');
    Route::get('orders/items/{order_item}/licences/check/{user_id}', [LicenceController::class, 'isUserEnrolled'])->name('licences.isUserEnrolled');
});

/*
|--------------------------------------------------------------------------
| Bundle Routes
|--------------------------------------------------------------------------
*/
Route::group(['middleware' => ['auth:sanctum']], function () {
    Route::apiResource('bundles', BundleController::class)->except(['destroy']);
});

/*
|--------------------------------------------------------------------------
| Visualisations Routes
|--------------------------------------------------------------------------
*/

Route::group(['middleware' => ['auth:sanctum']], function () {
    Route::get('activity', [DataVisController::class, 'getAllActivity']);
});

/*
|--------------------------------------------------------------------------
| Deployment Routes
|--------------------------------------------------------------------------
*/
//Route::group(['middleware' => ['auth:sanctum']], function () {
//    Route::post('deploy/{environment}', [DeploymentController::class, 'deploy']);
//    Route::get('deployments', [DeploymentController::class, 'getDeploymentHistory']);
//});
