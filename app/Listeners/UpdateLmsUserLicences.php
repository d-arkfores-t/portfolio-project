<?php

namespace App\Listeners;

use App\Events\UserLicencesAddedEvent;
use App\Http\Repositories\Lms;

class UpdateLmsUserLicences
{
    protected Lms $lms;

    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct(Lms $lmsRepo)
    {
        $this->lms = $lmsRepo;
    }

    /**
     * Handle the event.
     *
     * @param UserLicencesAddedEvent $event
     * @return void
     */
    public function handle(UserLicencesAddedEvent $event): void
    {
        $licencesNum = $event->getLicences()->count();
        $orderItem = $event->getOrderItem();
        $platformId = $orderItem->platform()?->id;

        $moodleApiAddr = $orderItem->platform()->first()?->web_address;
        $moodleApiToken = $orderItem->platform()->first()?->access_key;
        if (!empty($moodleApiAddr)) {
            $this->lms->setDomain($moodleApiAddr);
        }
        if (!empty($moodleApiToken)) {
            $this->lms->setToken($moodleApiToken);
        }

        if ($licencesNum > 0 && !empty($platformId)) {
            $this->lms->updatePurchasedLicences($platformId, $orderItem->get('id'), $licencesNum);
        }
    }
}
