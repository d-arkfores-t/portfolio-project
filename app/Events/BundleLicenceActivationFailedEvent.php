<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class BundleLicenceActivationFailedEvent extends BaseLoggedEvent
{
    protected string $action = 'User Licence Activation failed for Pre-defined Bundle';

    public function getDescription(): string
    {
        $template = 'User :user could not be assigned a licence for Bundle :bundle. :reason';
        return __($template, [
            'user' => $this->getProperty('user_name') ?: $this->getProperty('user_id'),
            'bundle' => $this->getSubject()->name,
            'reason' => $this->getProperty('reason'),
        ]);
    }
}
