<?php

namespace App\Contracts;

interface TempFileFactoryInterface
{
    public function make($filename): TempFileInterface;
}
