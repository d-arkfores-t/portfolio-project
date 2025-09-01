<?php

namespace App\Services\Archives;

use App\Contracts\ZipArchiveInterface;
use ZipArchive;

class ZipArchiveWrapper implements ZipArchiveInterface
{
    protected ZipArchive $zip;

    public function __construct(ZipArchive $zip)
    {
        $this->zip = $zip;
    }

    public function open(string $filename, int $flags = null): bool
    {
        return $this->zip->open($filename, $flags);
    }

    public function addFile(string $filename, string $localname = null): bool
    {
        return $this->zip->addFile($filename, $localname);
    }

    public function close(): bool
    {
        return $this->zip->close();
    }

    public function addFromString($name, $content): bool
    {
        return $this->zip->addFromString($name, $content);
    }
}
