<?php

namespace App\Factories;

use App\Contracts\TempFileFactoryInterface;
use App\Contracts\TempFileInterface;
use App\Services\Archives\TempFile;

class TempFileFactory implements TempFileFactoryInterface
{
    public function make($filename): TempFileInterface
    {
        return new TempFile($filename);
    }
}
