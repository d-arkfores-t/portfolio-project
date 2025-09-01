<?php

namespace App\Listeners\ActivityLog;

use App\Contracts\LoggableEventInterface;

class LogActivityListener
{
    public function handle(LoggableEventInterface $event): void
    {
        activity($event->getLogName())
            ->event($event->getAction())
            ->causedBy($event->getCausedBy())
            ->performedOn($event->getSubject())
            ->withProperties($event->getProperties())
            ->log($event->getDescription());
    }
}
