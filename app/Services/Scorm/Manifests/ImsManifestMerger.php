<?php

namespace App\Services\Scorm\Manifests;

use App\Factories\ImsManifestFactory;
use SimpleXMLElement;

/**
 * Responsible for merging multiple ImsManifest objects into one.
 */
class ImsManifestMerger
{
    protected ImsManifest $mergedManifest;

    public function __construct(ImsManifestFactory $mergedManifestFactory)
    {
        $this->mergedManifest = $mergedManifestFactory->make();
    }

    /**
     * Merges multiple manifests into a single ImsManifest.
     *
     * @param  ImsManifest  ...$manifests Variable number of manifest objects
     * @return ImsManifest
     */
    public function mergeManifests(ImsManifest ...$manifests): ImsManifest
    {
        // Basic validation
        if (count($manifests) === 0) {
            throw new \InvalidArgumentException('At least one manifest is required to merge.');
        }

        // Load an empty manifest (with the required namespaces, etc.)
        $this->mergedManifest->loadEmptyManifest();

        $this->addCommonMetadata();

        $this->mergeOrganizations(...$manifests);

        $this->mergeResources(...$manifests);

        // Return the newly combined manifest
        return $this->mergedManifest;
    }

    /**
     * Adds a minimal metadata section to the merged manifest.
     */
    protected function addCommonMetadata(): void
    {
        $xmlParser = $this->mergedManifest->getXmlElement();
        $metadataNode = $xmlParser->addChild('metadata');
        $metadataNode->addChild('schema', 'IMS Content');
        $metadataNode->addChild('schemaversion', '1.1');
    }

    /**
     * Merges the <organizations> from the first manifest as the base,
     * then appends <item> elements from all manifests into the base <organization>.
     *
     * @param  ImsManifest  ...$manifests
     */
    protected function mergeOrganizations(ImsManifest ...$manifests): void
    {
        $xmlParser = $this->mergedManifest->getXmlElement();
        // Add <organizations> to the merged manifest
        $orgRoot = $xmlParser->addChild('organizations', null, 'http://www.imsglobal.org/xsd/imscp_v1p1');

        // Use the first manifest's <organization> attributes/title as the base
        $firstOrg = $manifests[0]->getXmlElement()->organizations->organization[0] ?? null;
        if (!$firstOrg) {
            return; // no organizations in the first manifest
        }

        // Create the base <organization>
        $mergedOrgNode = $orgRoot->addChild('organization');

        // Copy attributes from the first manifest’s organization
        foreach ($firstOrg->attributes() as $attrKey => $attrValue) {
            $mergedOrgNode->addAttribute($attrKey, $attrValue);
        }
        // Copy the <title>
        if (isset($firstOrg->title)) {
            $mergedOrgNode->addChild('title', (string)$firstOrg->title);
        }

        // Append the 'item' structures from every manifest
        $counter = 1;
        foreach ($manifests as $manifest) {
            $currentOrg = $manifest->getXmlElement()->organizations->organization[0] ?? null;
            if (!$currentOrg) {
                continue;
            }

            // Append each <item> from the current organization
            foreach ($currentOrg->children() as $childNode) {
                if ($childNode->getName() === 'item') {
                    $this->cloneItemNode($childNode, $mergedOrgNode, $counter);
                    $counter++;
                }
            }
        }
    }

    /**
     * Clones a single <item> node into the merged organization's node, adjusting
     * the 'identifier' and 'identifierref' attributes for uniqueness.
     *
     * @param  SimpleXMLElement  $sourceItem
     * @param  SimpleXMLElement  $destOrgNode
     * @param  int               $counter
     */
    protected function cloneItemNode(SimpleXMLElement $sourceItem, SimpleXMLElement $destOrgNode, int $counter): void
    {
        $newItem = $destOrgNode->addChild('item', (string)$sourceItem);

        foreach ($sourceItem->attributes() as $attrKey => $attrValue) {
            $attrValue = (string) $attrValue;
            if ($attrKey === 'identifier') {
                $attrValue = "ITEM_{$counter}";
            } elseif ($attrKey === 'identifierref') {
                $attrValue = "RES_{$counter}";
            }
            $newItem->addAttribute($attrKey, $attrValue);
        }

        // Recursively copy child nodes (if any sub-items, etc.)
        $this->cloneChildNodes($sourceItem, $newItem);
    }

    /**
     * Appends <resources> from each manifest into the merged manifest, ensuring
     * each <resource> has a unique identifier.
     *
     * @param  ImsManifest  ...$manifests
     */
    protected function mergeResources(ImsManifest ...$manifests): void
    {
        $xmlParser = $this->mergedManifest->getXmlElement();
        // Create a <resources> node
        $xmlParser->addChild('resources', null, 'http://www.imsglobal.org/xsd/imscp_v1p1');

        $counter = 1;
        foreach ($manifests as $manifest) {
            $resourceElements = $manifest->getXmlElement()->resources->resource ?? [];
            foreach ($resourceElements as $resource) {
                $this->cloneResourceNode($resource, $xmlParser->resources, $counter);
                $counter++;
            }
        }
    }

    /**
     * Clones a single <resource> node, ensuring a unique identifier and setting SCORM attributes.
     *
     * @param  SimpleXMLElement  $sourceResource
     * @param  SimpleXMLElement  $destResources
     * @param  int               $counter
     */
    protected function cloneResourceNode(SimpleXMLElement $sourceResource, SimpleXMLElement $destResources, int $counter): void
    {
        $newResource = $destResources->addChild('resource');

        foreach ($sourceResource->attributes() as $attrKey => $attrValue) {
            $attrValue = (string) $attrValue;
            if ($attrKey === 'identifier') {
                $attrValue = "RES_{$counter}";
            }
            $newResource->addAttribute($attrKey, $attrValue);
        }

        // Mark it as a SCORM object
        $newResource->addAttribute(
            'adlcp:scormtype',
            'sco',
            'http://www.adlnet.org/xsd/adlcp_rootv1p2'
        );

        // Clone child elements (files, dependencies, etc.)
        $this->cloneChildNodes($sourceResource, $newResource);
    }

    /**
     * Recursively clones child nodes (including nested children) from source to destination.
     *
     * @param  SimpleXMLElement  $source
     * @param  SimpleXMLElement  $destination
     */
    protected function cloneChildNodes(SimpleXMLElement $source, SimpleXMLElement $destination): void
    {
        foreach ($source->children() as $child) {
            // Create a new node with the same name and text content
            $newChild = $destination->addChild($child->getName(), (string)$child);

            // Copy attributes
            foreach ($child->attributes() as $attrKey => $attrValue) {
                $newChild->addAttribute($attrKey, (string)$attrValue);
            }

            // Recurse deeper
            $this->cloneChildNodes($child, $newChild);
        }
    }
}
