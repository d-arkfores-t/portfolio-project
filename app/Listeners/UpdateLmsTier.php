<?php

namespace App\Listeners;

use App\Events\ClientUpdatedEvent;
use App\Events\OrderItemEventInterface;
use App\Http\Repositories\Lms;
use Exception;

class UpdateLmsTier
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
     * @param ClientUpdatedEvent $event
     * @return void
     * @throws Exception
     */
    public function handle(ClientUpdatedEvent $event): void
    {
        $client = $event->getClient();

        $tier = $client->wasChanged('tier');
        if ($tier) {
            $moodleApiAddr = $client->platforms()?->first()?->web_address;
            $moodleApiToken = $client->platforms()?->first()?->access_key;
            if (!empty($moodleApiAddr)) {
                $this->lms->setDomain($moodleApiAddr);
            }
            if (!empty($moodleApiToken)) {
                $this->lms->setToken($moodleApiToken);
            }

            $this->lms->updateTier($tier);
        }
    }
}
