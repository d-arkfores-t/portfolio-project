<?php

namespace App\Factories;

use App\Services\Scorm\Manifests\ImsManifest;
use Illuminate\Support\Collection;

class ImsManifestFactory
{
    protected SimpleXmlElementFactory $factory;

    public function __construct(SimpleXmlElementFactory $factory)
    {
        $this->factory = $factory;
    }

    public function make()
    {
        return new ImsManifest($this->factory);
    }

    public function makeFromXml(string $xml): ImsManifest
    {
        $manifest = $this->make();
        return $manifest->loadXmlContent($xml);
    }

    public function makeFromXmlCollection(Collection $xmlStrings): Collection
    {
        return $xmlStrings->map(function ($xmlString) {
            $manifest = $this->make();
            return $manifest->loadXmlContent($xmlString);
        });
    }
}
