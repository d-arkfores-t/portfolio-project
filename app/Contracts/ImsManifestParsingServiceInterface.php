<?php

namespace App\Contracts;

use Illuminate\Support\Collection;

interface ImsManifestParsingServiceInterface
{
    public function loadXmlContent(string $xmlContent): ImsManifestParsingServiceInterface;

    public function getItemsTitles(): Collection;

    public function getResourcesHrefs(): Collection;

    public function replaceResourceHrefs(int $counterStart = 1): ImsManifestParsingServiceInterface;

    public function getXmlContent(): string;
}
