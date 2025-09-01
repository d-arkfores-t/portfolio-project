<?php

namespace App\Providers;

use App\Contracts\ImsManifestParsingServiceInterface;
use App\Contracts\TempFileFactoryInterface;
use App\Contracts\TempFileInterface;
use App\Contracts\ZipArchiveInterface;
use App\Factories\SimpleXmlElementFactory;
use App\Factories\TempFileFactory;
use App\Services\Archives\TempFile;
use App\Services\Archives\ZipArchiveWrapper;
use App\Http\Clients\DynodbClient;
use App\Http\Repositories\Analytics;
use App\Http\Repositories\AnalyticsRepositoryInterface;
use App\Rules\CourseTypeMatches;
use App\Services\Scorm\Manifests\ImsManifest;
use Aws\DynamoDb\DynamoDbClient;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot(): void
    {
        //TODO: If any more custom validators added, refactor into custom Service Provider
        Validator::extend('course_type_matches', function ($attribute, $value, $parameters, $validator) {
            $courseType = $parameters[0];
            $courseTypeMatchesRule = new CourseTypeMatches($courseType);
            return $courseTypeMatchesRule->passes($attribute, $value);
        });

        $this->app->singleton(SimpleXmlElementFactory::class, function ($app) {
            return new SimpleXmlElementFactory();
        });
        $this->app->singleton(TempFileFactory::class, function ($app) {
            return new TempFileFactory();
        });

        $this->app->bind(
            DynoDbClient::class,
            function ($app) {
                return new DynoDbClient(
                    new DynamoDbClient([
                            'region' => config('app.aws.Default_region'),
                            'version' => '2012-08-10',
                            'credentials' => [
                                'key' => config('app.aws.Key'),
                                'secret' => config('app.aws.Secret')
                            ]
                        ]
                    )
                );
            }
        );

        $this->app->bind(
            TempFileFactoryInterface::class,
            TempFileFactory::class
        );
        $this->app->bind(
            ZipArchiveInterface::class,
            ZipArchiveWrapper::class
        );
        $this->app->bind(
            TempFileInterface::class,
            TempFile::class
        );
        $this->app->bind(
            ImsManifestParsingServiceInterface::class,
            ImsManifest::class
        );
        $this->app->bind(
            AnalyticsRepositoryInterface::class,
            Analytics::class
        );
    }
}
