<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class CourseAccessDeniedEvent extends BaseLoggedEvent
{
    protected string $action = 'User Denied Access to Course';

    public function getDescription(): string
    {
        $template = 'User :user was denied access to course :course';
        return __($template, [
            'user' => $this->getProperty('user_name') ?: $this->getProperty('user_id'),
            'course' => $this->getSubject()->name,
        ]);
    }
}
