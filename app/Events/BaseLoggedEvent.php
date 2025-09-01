<?php

namespace App\Events;

use App\Contracts\LoggableEventInterface;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Collection;

abstract class BaseLoggedEvent implements LoggableEventInterface
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    protected string $action = 'Logged Event';
    protected mixed $causedBy;
    protected Model $subject;
    protected Collection $properties;
    protected ?string $logName;

    /**
     * Create a new event instance.
     *
     * @param Model $subject
     * @param Model|null $causedBy
     * @param array $properties
     * @param string|null $logName
     */
    public function __construct(Model $subject, mixed $causedBy, array $properties = [], ?string $logName = null)
    {
        $this->properties = collect($properties);
        $this->causedBy = $causedBy;
        $this->subject = $subject;
        $this->logName = $logName;
    }

    public function getAction(): string
    {
        return $this->action;
    }

    public function getCausedBy(): mixed
    {
        return $this->causedBy;
    }

    public function getSubject(): Model
    {
        return $this->subject;
    }

    public function getProperties(): Collection
    {
        return $this->properties;
    }

    public function getProperty(string $key): mixed
    {
        return $this->properties->get($key);
    }

    public function getLogName(): ?string
    {
        return $this->logName;
    }
}
