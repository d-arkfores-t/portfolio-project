<?php

namespace App\Contracts;

interface TempFileInterface
{
    public function __construct(string $filename);
    public function create(): self;
    public function writeContent(string $content): self;
    public function cleanup(): self;
    public function getFilePath(): string;
    public function getFileName(): string;
    public function getFileType(): string;
}
