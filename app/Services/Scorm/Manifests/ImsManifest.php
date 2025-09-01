<?php

namespace App\Services\Scorm\Manifests;

use App\Contracts\ImsManifestParsingServiceInterface;
use SimpleXMLElement;
use Illuminate\Support\Collection;
use App\Factories\SimpleXmlElementFactory;

/**
 * This class encapsulates:
 * 1. A single IMS Manifest (via SimpleXMLElement).
 * 2. Static "loader" methods to build ImsManifest objects from XML.
 * 3. Editing/manipulation methods (e.g., replacing resource HREFs).
 */
class ImsManifest implements ImsManifestParsingServiceInterface
{

    protected SimpleXMLElement $xml;

    protected SimpleXmlElementFactory $factory;

    /**
     * Constructor accepts a SimpleXMLElement to wrap.
     *
     * @param  SimpleXmlElementFactory  $factory
     */
    public function __construct(SimpleXmlElementFactory $factory)
    {
        $this->factory = $factory;
        return $this;
    }

    /**
     * Create a new empty IMS Manifest with the correct namespaces and structure.
     *
     * @return ImsManifest
     */
    public function loadEmptyManifest(): self
    {
        $emptyXml = '<?xml version="1.0" encoding="UTF-8"?>
                    <manifest xmlns="http://www.imsglobal.org/xsd/imscp_v1p1"
                    xmlns:imsmd="http://www.imsglobal.org/xsd/imsmd_v1p2"
                    xmlns:adlcp="http://www.adlnet.org/xsd/adlcp_rootv1p2"
                    identifier="MERGED-MANIFEST"
                    version="1.1" />';

        $this->xml = $this->factory->make($emptyXml);
        return $this;
    }

    /**
     * Create a new empty IMS Manifest with the correct namespaces and structure.
     *
     * @param  string  $xmlContent
     * @return ImsManifest
     */
    public function loadXmlContent(string $xmlContent): self
    {
        $this->xml = $this->factory->make($xmlContent);
        return $this;
    }

    /**
     * Get the underlying SimpleXMLElement (for advanced operations).
     *
     * @return SimpleXMLElement
     */
    public function getXmlElement(): SimpleXMLElement
    {
        return $this->xml;
    }

    /**
     * Get the manifest as an XML string.
     *
     * @return string
     */
    public function getXmlContent(): string
    {
        return $this->xml->asXML() ?: '';
    }

    /**
     * Retrieve a collection of <item> elements under the (first) <organization>.
     *
     * @return Collection<SimpleXMLElement>
     */
    public function getItemElements(): Collection
    {
        $items = $this->xml->organizations->organization->item ?? [];
        return collect($items);
    }

    /**
     * Returns a collection of <item> titles.
     *
     * @return Collection<string>
     */
    public function getItemsTitles(): Collection
    {
        return $this->getItemElements()
            ->map(fn ($item) => (string) $item->title);
    }

    /**
     * Retrieve a collection of <resource> elements.
     *
     * @return Collection<SimpleXMLElement>
     */
    public function getResourceElements(): Collection
    {
        $resources = $this->xml->resources->resource ?? [];
        return collect($resources);
    }

    /**
     * Returns a collection of 'href' attributes from <resource> elements.
     *
     * @return Collection<string>
     */
    public function getResourcesHrefs(): Collection
    {
        return $this->getResourceElements()
            ->map(fn ($resource) => (string)$resource['href'])
            ->values();
    }

    /**
     * Replaces each <resource> 'href' attribute with something like 'connector1.html', 'connector2.html', etc.
     *
     * @param  int    $startNumber  The numbering at which to start the connector name.
     * @param  string $baseFilename Base filename to use (e.g., "connector" -> "connector1.html").
     * @return void
     */
    public function replaceResourceHrefs(int $startNumber = 1, string $baseFilename = 'connector'): self
    {
        $resources = $this->getResourceElements();

        foreach ($resources as $resource) {
            $resource['href'] = "{$baseFilename}{$startNumber}.html";
            $startNumber++;
        }

        return $this;
    }

    /**
     * Example of how you can edit <item> titles by adding a prefix.
     *
     * @param  string  $prefix
     * @return void
     */
    public function prefixItemTitles(string $prefix): self
    {
        $items = $this->getItemElements();
        foreach ($items as $item) {
            if (isset($item->title)) {
                $item->title = $prefix . (string) $item->title;
            }
        }

        return $this;
    }
}
