<?php

namespace App\Services\Scorm;

use App\Contracts\ImsManifestParsingServiceInterface;
use App\Factories\SimpleXmlElementFactory;
use Exception;
use Illuminate\Support\Collection;
use InvalidArgumentException;
use SimpleXMLElement;

/**
 * This service handles all parsing and merging functionality for IMS manifest files.
 *
 * It can:
 * - Merge multiple IMS manifest XML contents into a single, consolidated manifest.
 * - Retrieve data such as item titles and resource HREFs.
 * - Replace resource HREFs with a sequential naming pattern.
 */
class ImsManifestParsingService implements ImsManifestParsingServiceInterface
{
    /**
     * A factory that instantiates SimpleXMLElement objects.
     *
     * @var SimpleXmlElementFactory
     */
    protected SimpleXmlElementFactory $xmlFactory;

    /**
     * Holds the manifest XML content currently being operated on.
     *
     * @var string
     */
    protected string $xmlContent;

    /**
     * ImsManifestParsingService constructor.
     *
     * @param  SimpleXmlElementFactory  $xmlFactory
     */
    public function __construct(SimpleXmlElementFactory $xmlFactory)
    {
        $this->xmlFactory = $xmlFactory;
    }

    /**
     * Merge multiple IMS manifest XML contents into a single manifest file string.
     *
     * @param  string  ...$manifestXmlStrings Variable number of XML contents.
     * @return string
     */
    public function mergeImsManifestFiles(string ...$manifestXmlStrings): string
    {
        // Step 1: Validate input
        $this->validateInputArray($manifestXmlStrings);

        // Step 2: Create an empty IMS manifest that will serve as the merged result
        $mergedManifest = $this->createMergedManifest();

        // Step 3: Add common metadata
        $this->addMetadataToManifest($mergedManifest);

        // Step 4: Combine organizations from the provided XML strings
        $this->addOrganizationsToManifest($mergedManifest, $manifestXmlStrings);

        // Step 5: Combine resources from the provided XML strings
        $this->addResourcesToManifest($mergedManifest, $manifestXmlStrings);

        // Finally, return the merged manifest as a string
        return $mergedManifest->asXML();
    }

    /**
     * Ensures that at least one manifest file content is provided.
     *
     * @param  array  $manifestXmlStrings
     * @throws InvalidArgumentException
     */
    protected function validateInputArray(array $manifestXmlStrings): void
    {
        if (empty($manifestXmlStrings)) {
            throw new InvalidArgumentException("At least one manifest file must be provided.");
        }
    }

    /**
     * Creates a new SimpleXMLElement object representing an empty IMS manifest.
     *
     * @return SimpleXMLElement
     */
    protected function createMergedManifest(): SimpleXMLElement
    {
        return $this->xmlFactory->make(
            '<manifest xmlns="http://www.imsglobal.org/xsd/imscp_v1p1"
                xmlns:imsmd="http://www.imsglobal.org/xsd/imsmd_v1p2"
                xmlns:adlcp="http://www.adlnet.org/xsd/adlcp_rootv1p2"
                identifier="MERGED-MANIFEST"
                version="1.1" />'
        );
    }

    /**
     * Adds metadata elements to the merged manifest.
     *
     * @param  SimpleXMLElement  $mergedManifest
     */
    protected function addMetadataToManifest(SimpleXMLElement $mergedManifest): void
    {
        $metadataNode = $mergedManifest->addChild('metadata');
        $metadataNode->addChild('schema', 'IMS Content');
        $metadataNode->addChild('schemaversion', '1.1');
    }

    /**
     * Adds all 'organization' nodes from the first manifest and subsequently appends
     * organizational 'item' entries from every manifest.
     *
     * @param  SimpleXMLElement  $mergedManifest
     * @param  array            $manifestXmlStrings
     */
    protected function addOrganizationsToManifest(SimpleXMLElement $mergedManifest, array $manifestXmlStrings): void
    {
        // Create the <organizations> node in the merged manifest
        $organizationsRoot = $mergedManifest->addChild(
            'organizations',
            null,
            'http://www.imsglobal.org/xsd/imscp_v1p1'
        );

        // Use the first manifest's initial organization structure
        $firstXml = $this->xmlFactory->make($manifestXmlStrings[0]);
        $firstOrganization = $firstXml->organizations->organization[0];
        $mergedOrgNode = $organizationsRoot->addChild('organization');

        // Copy all attributes from the original <organization> to the merged node
        foreach ($firstOrganization->attributes() as $attributeKey => $attributeValue) {
            $mergedOrgNode->addAttribute($attributeKey, $attributeValue);
        }

        // Copy the <title> node to the merged <organization>
        $mergedOrgNode->addChild('title', $firstOrganization->title->__toString());

        // Append 'item' entries from each manifest's <organization>
        $orgCounter = 1;
        foreach ($manifestXmlStrings as $xmlContent) {
            $currentXml = $this->xmlFactory->make($xmlContent);
            $currentOrg = $currentXml->organizations->organization[0];

            // Append each 'item' inside the current organization's structure
            $this->appendOrganizationItems($currentOrg, $mergedOrgNode, $orgCounter);
            $orgCounter++;
        }
    }

    /**
     * Appends all <resources> from each manifest to the merged manifest.
     *
     * @param  SimpleXMLElement  $mergedManifest
     * @param  array            $manifestXmlStrings
     */
    protected function addResourcesToManifest(SimpleXMLElement $mergedManifest, array $manifestXmlStrings): void
    {
        // Create <resources> node inside the merged manifest
        $mergedManifest->addChild(
            'resources',
            null,
            'http://www.imsglobal.org/xsd/imscp_v1p1'
        );

        $resourceCounter = 1;
        foreach ($manifestXmlStrings as $xmlContent) {
            $currentXml = $this->xmlFactory->make($xmlContent);
            $this->mergeResources($currentXml, $mergedManifest->resources, $resourceCounter);
        }
    }

    /**
     * Iterates through <resource> elements in a given manifest and adds them to the merged manifest.
     *
     * @param  SimpleXMLElement  $sourceManifest
     * @param  SimpleXMLElement  $destinationResources
     * @param  int               $resourceCounter
     */
    protected function mergeResources(
        SimpleXMLElement $sourceManifest,
        SimpleXMLElement $destinationResources,
        int &$resourceCounter
    ): void {
        foreach ($sourceManifest->resources->resource as $originalResource) {
            $this->addResource($destinationResources, $originalResource, $resourceCounter);
            $resourceCounter++;
        }
    }

    /**
     * Clones a single <resource> element, modifying the identifier to keep uniqueness,
     * and appends it to the merged manifest's <resources>.
     *
     * @param  SimpleXMLElement  $destinationResources
     * @param  SimpleXMLElement  $originalResource
     * @param  int               $resourceCounter
     */
    protected function addResource(
        SimpleXMLElement $destinationResources,
        SimpleXMLElement $originalResource,
        int $resourceCounter
    ): void {
        // Create a new <resource> node inside the merged manifest
        $importedResource = $destinationResources->addChild('resource');

        // Copy attributes, with a modified 'identifier' and SCORM attribute
        foreach ($originalResource->attributes() as $attributeKey => $attributeValue) {
            if ($attributeKey === 'identifier') {
                // Modify 'identifier' to be unique within the merged manifest
                $attributeValue = "RES_{$resourceCounter}";
            }
            $importedResource->addAttribute($attributeKey, $attributeValue);
        }

        // This attribute indicates that the resource is a SCORM object
        $importedResource->addAttribute(
            'adlcp:scormtype',
            'sco',
            'http://www.adlnet.org/xsd/adlcp_rootv1p2'
        );

        // Recursively clone child nodes of the original <resource>
        $this->cloneChildElements($originalResource, $importedResource);
    }

    /**
     * Appends the 'item' elements (and their children) from one organization to another,
     * ensuring each newly added 'item' has unique references.
     *
     * @param  SimpleXMLElement  $sourceOrg
     * @param  SimpleXMLElement  $destinationOrg
     * @param  int               $orgCounter
     */
    protected function appendOrganizationItems(
        SimpleXMLElement $sourceOrg,
        SimpleXMLElement $destinationOrg,
        int $orgCounter
    ): void {
        foreach ($sourceOrg->children() as $childNode) {
            // We only care about <item> elements
            if ($childNode->getName() === 'item') {
                // Create a new <item> node with the same content as the source
                $newItemNode = $destinationOrg->addChild($childNode->getName(), (string)$childNode);

                // Copy and modify attributes for uniqueness
                foreach ($childNode->attributes() as $attributeKey => $attributeValue) {
                    if ($attributeKey === 'identifier') {
                        $attributeValue = "ITEM_{$orgCounter}";
                    } elseif ($attributeKey === 'identifierref') {
                        $attributeValue = "RES_{$orgCounter}";
                    }
                    $newItemNode->addAttribute($attributeKey, $attributeValue);
                }

                // Recursively copy any children the <item> has (e.g., sub-items)
                $this->cloneChildElements($childNode, $newItemNode);
            }
        }
    }

    /**
     * Recursively copies all children of a given XML element into another.
     *
     * @param  SimpleXMLElement  $sourceElement
     * @param  SimpleXMLElement  $destinationElement
     */
    protected function cloneChildElements(
        SimpleXMLElement $sourceElement,
        SimpleXMLElement $destinationElement
    ): void {
        foreach ($sourceElement->children() as $childNode) {
            // Add the child, preserving node name and inner text
            $newChildNode = $destinationElement->addChild($childNode->getName(), (string)$childNode);

            // Copy all attributes
            foreach ($childNode->attributes() as $attributeKey => $attributeValue) {
                $newChildNode->addAttribute($attributeKey, $attributeValue);
            }

            // Recursively clone children
            $this->cloneChildElements($childNode, $newChildNode);
        }
    }

    /**
     * Loads XML content so it can be parsed or manipulated in subsequent operations.
     *
     * @param  string  $xmlContent
     * @return $this
     */
    public function loadXmlContent(string $xmlContent): ImsManifestParsingService
    {
        $this->xmlContent = $xmlContent;
        return $this;
    }

    /**
     * Retrieves the <title> of all <item> elements in the current manifest.
     *
     * @return Collection
     */
    public function getItemsTitles(): Collection
    {
        $loadedXml = $this->attemptGetXml();

        $titles = [];
        foreach ($loadedXml->organizations->organization->item as $item) {
            $titles[] = (string) $item->title;
        }

        return collect($titles);
    }

    /**
     * Collects all 'href' attribute values from <resource> elements in the current manifest.
     *
     * @return Collection
     */
    public function getResourcesHrefs(): Collection
    {
        $loadedXml = $this->attemptGetXml();

        $hrefs = collect();
        foreach ($loadedXml->resources->resource as $resource) {
            $hrefs->push((string)$resource['href']);
        }

        return $hrefs;
    }

    /**
     * Replaces each <resource> 'href' with a connector file name (e.g., connector1.html).
     *
     * @param  int  $counterStart The number at which to start the connector naming.
     * @return ImsManifestParsingServiceInterface
     */
    public function replaceResourceHrefs(int $counterStart = 1): ImsManifestParsingServiceInterface
    {
        $loadedXml = $this->attemptGetXml();

        foreach ($loadedXml->resources->resource as $resource) {
            // Replace 'href' with a sequentially named connector file
            $resource['href'] = "connector{$counterStart}.html";
            $counterStart++;
        }

        // Store the modified XML back into $this->xmlContent
        $this->xmlContent = $loadedXml->asXML();

        return $this;
    }

    /**
     * Attempts to parse the current XML content. Throws an exception if nothing is loaded.
     *
     * @return SimpleXMLElement
     * @throws Exception
     */
    protected function attemptGetXml(): SimpleXMLElement
    {
        if (!empty($this->xmlContent)) {
            return $this->xmlFactory->make($this->xmlContent);
        }

        throw new Exception('XML content not loaded');
    }

    /**
     * Returns the current XML content string.
     *
     * @return string
     */
    public function getXmlContent(): string
    {
        return $this->xmlContent;
    }
}
