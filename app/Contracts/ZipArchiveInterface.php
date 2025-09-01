<?php

namespace App\Contracts;

interface ZipArchiveInterface
{
    const CREATE = 1;

    public function open(string $filename, int $flags = null): bool;
    public function addFile(string $filename, string $localname = null): bool;
    public function close(): bool;
    public function addFromString($name, $content);
}
