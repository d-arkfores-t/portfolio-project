<?php

namespace App\Providers;

use App\Events\BundleLicenceActivationFailedEvent;
use App\Events\ClientUpdatedEvent;
use App\Events\CourseAccessDeniedEvent;
use App\Events\CourseAccessedEvent;
use App\Events\CourseLicenceActivationFailedEvent;
use App\Events\LicenceActivatedEvent;
use App\Events\OrderItemCreatedEvent;
use App\Events\UserLicencesAddedEvent;
use App\Listeners\ActivityLog\LogActivityListener;
use App\Listeners\UpdateLmsTier;
use App\Listeners\UpdateLmsUserLicences;
use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Event;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event listener mappings for the application.
     *
     * @var array
     */
    protected $listen = [
        Registered::class => [
            SendEmailVerificationNotification::class,
        ],
        ClientUpdatedEvent::class => [
            UpdateLmsTier::class
        ],
        OrderItemCreatedEvent::class => [
        ],
        UserLicencesAddedEvent::class => [
            UpdateLmsUserLicences::class
        ],
    ];

    /**
     * Register any events for your application.
     *
     * @return void
     */
    public function boot()
    {
        parent::boot();

        $this->registerSharedListener([
            CourseAccessedEvent::class,
            LicenceActivatedEvent::class,
            CourseLicenceActivationFailedEvent::class,
            BundleLicenceActivationFailedEvent::class,
            CourseAccessDeniedEvent::class,
        ], LogActivityListener::class);
    }

    /**
     * Helper to register shared listener mappings.
     */
    private function registerSharedListener(array $events, string $listener)
    {
        foreach ($events as $event) {
            Event::listen($event, $listener);
        }
    }
}
