<?php

namespace App\Services\Archives;

use App\Contracts\TempFileInterface;

class TempFile implements TempFileInterface
{
    private string $filePath;
    private string $fileName;
    private string $fileType;

    public function __construct(string $filename)
    {
        if (!empty($filename)) {
            $this->filePath = sys_get_temp_dir();
            $this->fileName = basename($filename);
            $this->fileType = pathinfo($filename, PATHINFO_EXTENSION);
        }
    }

    public function create(): static
    {
        $this->filePath = tempnam($this->filePath, $this->fileName);
        return $this;
    }

    public function writeContent(string $content): static
    {
        file_put_contents($this->filePath, $content);
        return $this;
    }

    public function cleanup(): static
    {
        if (file_exists($this->filePath)) {
            unlink($this->filePath);
        }
        return $this;
    }

    public function getFilePath(): string
    {
        return $this->filePath;
    }

    public function getFileName(): string
    {
        return $this->fileName;
    }

    public function getFileType(): string
    {
        return $this->fileType;
    }
}
