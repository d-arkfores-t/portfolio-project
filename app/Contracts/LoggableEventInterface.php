<?php

namespace App\Contracts;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

interface LoggableEventInterface
{
    public function __construct(Model $subject, ?Model $causedBy, array $properties = [], ?string $logName = null);

    public function getAction(): string;

    public function getDescription(): string;

    public function getProperties(): Collection;

    public function getLogName(): ?string;

    public function getCausedBy(): mixed;

    public function getSubject(): Model;
}
