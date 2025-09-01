<?php

namespace App\Services\Archives;

use App\Contracts\TempFileInterface;
use App\Contracts\ZipArchiveInterface;
use App\Exceptions\ApiException;
use App\Factories\TempFileFactory;
use Exception;
use Illuminate\Support\Collection;

class ArchiveHelper
{
    protected ZipArchiveInterface $zip;
    protected TempFileFactory $tempFileFactory;

    public function __construct(ZipArchiveInterface $zip, TempFileFactory $tempFileFactory)
    {
        $this->zip = $zip;
        $this->tempFileFactory = $tempFileFactory;
    }

    public function addFile(string $filePath, string $localName): self
    {
        $this->zip->addFile($filePath, $localName);
        return $this;
    }

    public function addFileFromString(string $filename, string $content): self
    {
        $this->zip->addFromString($filename, $content);
        return $this;
    }

    public function addFilesToArchive(array $files): self
    {
        foreach ($files as $localName => $filePath) {
            $this->addFile($filePath, $localName);
        }
        return $this;
    }

    public function createZip(string $filename): self
    {
        $success = $this->zip->open($filename, $this->zip::CREATE);

        if ($success !== true) {
            throw new Exception('Failed to create zip archive');
        }

        return $this;
    }

    /**
     * Takes a Collection of TempFileInterface objects and wraps them in a zip archive
     *
     * @param Collection $files
     * @param string $name
     * @return TempFileInterface
     * @throws ApiException
     */
    public function wrapFilesInArchive(Collection $files, string $name = 'archive'): TempFileInterface
    {
        if (!$files->every(fn($item) => $item instanceof TempFileInterface)) {
            throw new ApiException('All files must implement TempFileInterface');
        }

        $parentZipFile = $this->tempFileFactory
            ->make("$name.zip")
            ->create();

        $zip = $this->createZip(
            $parentZipFile->getFilePath()
        );

        $fileNames = [];
        $files->each(function (TempFileInterface $childArchive) use (&$fileNames, $zip) {
            $fileName = $childArchive->getFileName();

            if (in_array($fileName, $fileNames)) {
                throw new ApiException("Duplicate file name detected: $fileName");
            }
            $fileNames[] = $fileName;

            $zip->addFile($childArchive->getFilePath(), $fileName);
        });

        $zip->finalise();

        $files->each(function (TempFileInterface $childArchive) {
            $childArchive->cleanup();
        });

        return $parentZipFile;
    }

    public function finalise(): bool
    {
        return $this->zip->close();
    }
}
