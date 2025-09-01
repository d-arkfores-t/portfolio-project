<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class CourseLicenceActivationFailedEvent extends BaseLoggedEvent
{
    protected string $action = 'User Licence Activation failed for Course';

    public function getDescription(): string
    {
        $template = 'User :user could not be assigned a licence for Course :course. :reason';
        return __($template, [
            'user' => $this->getProperty('user_name') ?: $this->getProperty('user_id'),
            'course' => $this->getSubject()->name,
            'reason' => $this->getProperty('reason'),
        ]);
    }
}
