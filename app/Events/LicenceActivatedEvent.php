<?php

namespace App\Events;

class LicenceActivatedEvent extends BaseLoggedEvent
{
    protected string $action = 'Licence activated by User';

    public function getDescription(): string
    {
        $template = 'User :user activated a licence from client :client';

        return __($template, [
            'user' => $this->getProperty('user_name') ?: $this->getProperty('user_id'),
            'client' => $this->getSubject()->getClient()->name,
        ]);
    }
}
