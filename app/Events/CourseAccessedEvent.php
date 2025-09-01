<?php

namespace App\Events;

class CourseAccessedEvent extends BaseLoggedEvent
{
    protected string $action = 'Course accessed by User';

    public function getDescription(): string
    {
        $template = 'User :user Accessed Course :course';

        return __($template, [
            'user' => $this->getProperty('user_name') ?: $this->getProperty('user_id'),
            'course' => $this->getSubject()->name,
        ]);
    }
}
