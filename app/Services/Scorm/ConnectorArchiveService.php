<?php

namespace App\Services\Scorm;

use App\Contracts\ImsManifestParsingServiceInterface;
use App\Contracts\TempFileFactoryInterface;
use App\Contracts\TempFileInterface;
use App\Factories\ImsManifestFactory;
use App\Models\Client;
use App\Models\Course;
use App\Services\Archives\ArchiveHelper;
use App\Services\ConnectorService;
use App\Services\Scorm\Manifests\ImsManifestMerger;
use Exception;
use Illuminate\Contracts\Filesystem\FileNotFoundException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Str;

class ConnectorArchiveService
{
    const CLIENT_TEMPLATE_PLACEHOLDER = '@@CLIENT@@';

    protected ConnectorService $scormConnectorService;
    protected TempFileFactoryInterface $tempFileFactory;
    protected ImsManifestFactory $manifestFactory;
    protected ImsManifestMerger $manifestMerger;
    protected ArchiveHelper $archiveHelper;

    protected Course $course;
    protected ?Client $client;
    protected int $identifier;

    public function __construct(ConnectorService $scormConnectorService,
                                TempFileFactoryInterface $tempFileFactory,
                                ImsManifestFactory $manifestFactory,
                                ImsManifestMerger $manifestMerger,
                                ArchiveHelper $archiveHelper)
    {
        $this->scormConnectorService = $scormConnectorService;
        $this->tempFileFactory = $tempFileFactory;
        $this->manifestFactory = $manifestFactory;
        $this->manifestMerger = $manifestMerger;
        $this->archiveHelper = $archiveHelper;
    }

    /**
     * Create a temporary SCORM connector archive for download
     *
     * This method creates a temporary SCORM connector archive for a given course and module.
     * The archive is intended for download and should be cleaned up after.
     *
     * @param  Collection  $modules
     * @param  TempFileInterface  $tempXmlFile
     * @param  Collection  $courseEntryPaths
     * @param  int|null  $iterationOverride
     * @return TempFileInterface
     * @throws Exception
     */
    protected function createScormConnectorArchive(Collection|string $modules, TempFileInterface $tempXmlFile, Collection $courseEntryPaths, ?int $iterationOverride = null): TempFileInterface
    {
        $name = is_string($modules) ? $modules : $this->course->name;

        //Create a temporary connector file for each entry file
        $tempConnectorFiles = $this->createTempConnectorFiles($modules, $courseEntryPaths, $iterationOverride);

        //Create a temporary ZIP file containing the modified imsmanifest.xml file and the generated connector files
        $tempZipFile = $this->createTempZipFile($name, $tempXmlFile, $tempConnectorFiles);

        //Clean up the temporary connector files and XML file
        $this->cleanupTempFiles($tempXmlFile, $tempConnectorFiles);

        return $tempZipFile;
    }

    /**
     * Loops through entry-files and creates connector files from the template
     *
     * NOTE: $iterationOverride is used for individual connector files, as these need to be iterated across multiple zip files
     *
     * @param Collection $modules
     * @param Collection $courseEntryPaths
     * @param int|null $iterationOverride
     * @return Collection
     */
    protected function createTempConnectorFiles(Collection $modules, Collection $courseEntryPaths, ?int $iterationOverride): Collection
    {
        $tempConnectorFiles = collect();
        $courseEntryPaths->each(function ($entryFile, $i) use ($modules, $tempConnectorFiles, $iterationOverride) {
            $iteration = $iterationOverride ?? $i + 1;

            $tempConnectorFiles[] = $this->createConnectorFile($modules[$i], $entryFile, $iteration);
        });

        return $tempConnectorFiles;
    }

    protected function cleanupTempFiles(TempFileInterface $tempXmlFile, Collection $tempConnectorFiles): void
    {
        $tempXmlFile->cleanup();
        $tempConnectorFiles->each(function (TempFileInterface $tempFile) {
            $tempFile->cleanup();
        });
    }

    /**
     * Create a parent zip file
     *
     * This method creates a parent zip file that contains all the child archives.
     *
     * @param Collection $childArchives
     * @return TempFileInterface
     * @throws Exception
     */
    protected function createParentArchive(Collection $childArchives): TempFileInterface
    {
        return $this->archiveHelper->wrapFilesInArchive($childArchives, $this->course->scorm_package);
    }

    /**
     * Create SCORM connector archives for a given directory
     *
     * This method creates SCORM connector archives for each child directory of the given directory.
     * It then places these archives into a parent archive for the current directory.
     *
     * @return TempFileInterface
     * @throws FileNotFoundException
     */
    public function createIndividualArchives(): TempFileInterface
    {
        $archives = $this->attemptToCreateChildArchives();
        if ($archives->isNotEmpty()) {
            return $this->createParentArchive($archives);
        }

        throw new Exception("No SCORM Package found for: {$this->course->name}");
    }

    /**
     * Loop through the directories and attempt to create child archives
     *
     * Only directories that contain an imsmanifest.xml file will be processed.
     *
     * @return Collection
     * @throws FileNotFoundException
     */
    protected function attemptToCreateChildArchives(): Collection
    {
        $childArchives = collect();

        $connectorIteration = 1;
        foreach (Storage::disk('scorm')->directories($this->course->scorm_package) as $fileInfo) {
            $module = Str::afterLast($fileInfo, '/');
            $manifestPath = "$fileInfo/imsmanifest.xml";

            if (Storage::disk('scorm')->exists($manifestPath)) {
                //Returns the paths to all entry files referenced in the imsmanifest.xml file
                $courseEntryPaths = $this->scormConnectorService->getCachedEntryFileNames($manifestPath, true);
                $tempXmlFile = $this->createXmlManifestFile($module, null, $connectorIteration);
                $childArchives[] = $this->createScormConnectorArchive(collect($module), $tempXmlFile, $courseEntryPaths, $connectorIteration);
                $connectorIteration++;
            }

        }

        return $childArchives;
    }

    /**
     * @throws FileNotFoundException
     */
    public function createCombinedArchive(): TempFileInterface
    {
        $manifests = collect();
        $modules = collect();

        $this->collectModuleManifests($manifests, $modules);

        $combinedManifestXml = $this->manifestMerger
            ->mergeManifests(...$manifests)
            ->getXmlContent();

        $courseEntryPaths = $this->scormConnectorService->getCachedEntryFileNames($combinedManifestXml);
        $tempXmlFile = $this->createXmlManifestFile(null, $combinedManifestXml);

        return $this->createScormConnectorArchive($modules, $tempXmlFile, $courseEntryPaths);
    }

    /**
     * Loop through the course directories and collect the module names & manifest paths
     *
     * @param Collection $manifests
     * @param Collection $modules
     * @return void
     * @throws FileNotFoundException
     */
    protected function collectModuleManifests(Collection $manifests, Collection $modules): void
    {
        $assessmentModule = $this->course->scorm_assessment;
        $assessmentManifest = null;

        foreach (Storage::disk('scorm')->directories($this->course->scorm_package) as $fileInfo) {
            $module = Str::afterLast($fileInfo, '/');
            $filePath = "$fileInfo/imsmanifest.xml";

            if (file_exists(Storage::disk('scorm')->path($filePath))) {
                $xml = Storage::disk('scorm')->get($filePath);

                if (!empty($assessmentModule) && $module === $assessmentModule) {
                    $assessmentManifest = $this->manifestFactory->makeFromXml($xml);
                } else {
                    $manifests[] = $this->manifestFactory->makeFromXml($xml);
                    $modules[] = $module;
                }
            }
        }

        //Ensure assessment is placed at end of collection
        if ($assessmentManifest) {
            $manifests[] = $assessmentManifest;
            $modules[] = $assessmentModule;
        }
    }

    /**
     * Create a temporary XML file
     *
     * This method creates a temporary XML file for a given course and module.
     *
     * @param  string|null  $module
     * @param  string|null  $xmlContents
     * @param  int  $customIteration
     * @return TempFileInterface
     * @throws FileNotFoundException
     */
    protected function createXmlManifestFile(string $module = null, string $xmlContents = null, int $customIteration = 1): TempFileInterface
    {
        if (empty($xmlContents)) {
            $xmlContents = Storage::disk('scorm')->get("{$this->course->scorm_package}/$module/imsmanifest.xml");
        }
        $courseSlug = Str::slug($this->course->name);

        $xmlContents = $this->manifestFactory
            ->makeFromXml($xmlContents)
            ->replaceResourceHrefs($customIteration)
            ->getXmlContent();

        return $this->tempFileFactory->make("manifest-$courseSlug.xml")
            ->create()
            ->writeContent($xmlContents);
    }

    /**
     * Create a temporary HTML file
     *
     * This method creates a temporary HTML file for a given course, module, and XML path.
     *
     * @param string $module
     * @param string $courseEntryPath
     * @param int $iteration
     * @return TempFileInterface
     */
    protected function createConnectorFile(string $module, string $courseEntryPath, int $iteration): TempFileInterface
    {
        $identifier = $this->identifier;
        $client = $this?->client?->id ?: self::CLIENT_TEMPLATE_PLACEHOLDER;
        $isCustom = $client !== self::CLIENT_TEMPLATE_PLACEHOLDER;
        $lessonId = "connector$iteration.html";
        $courseId = $this->course->id;
        $params = [
            'receiverUrl' => URL::to("/scorm/receiver/courses/$courseId/$module/$courseEntryPath", [], true),
            'connectorApi' => URL::to("/api/connectors/$identifier/custom/token", [], true),
            'clientId' => $client,
            'lessonId' => $lessonId,
            'courseName' => $this->course->name,
        ];

        if ($isCustom) {
            $htmlContent = View::make('Scorm/launch-custom', $params)->render();
        } else {
            $params['connectorApi'] = URL::to("/api/client/$client/bundle/$identifier/token", [], true);
            $htmlContent = View::make('Scorm/launch', $params)->render();
        }

        return $this->tempFileFactory->make($lessonId)
            ->create()
            ->writeContent($htmlContent);
    }


    /**
     * Create a temporary ZIP file
     *
     * This method creates a temporary ZIP file for a given course, module, XML path, and HTML path.
     *
     * @param string $name
     * @param TempFileInterface $tempXmlFile
     * @param Collection $tempEntryFiles
     * @return TempFileInterface
     * @throws Exception
     */
    protected function createTempZipFile(string $name, TempFileInterface $tempXmlFile, Collection $tempEntryFiles): TempFileInterface
    {
        $tempZipFile = $this->tempFileFactory
            ->make("$name.zip")
            ->create();

        $zip = $this->archiveHelper->createZip(
                $tempZipFile->getFilePath()
            );

        $this->addFilesToZip($zip, $tempXmlFile, $tempEntryFiles);

        $zip->finalise();

        return $tempZipFile;
    }

    /**
     * Add files to the ZIP archive
     *
     * This method adds files to the ZIP archive.
     *
     * @param ArchiveHelper $zip
     * @param TempFileInterface $tempXmlFile
     * @param Collection $tempEntryFiles
     */
    protected function addFilesToZip(ArchiveHelper $zip, TempFileInterface $tempXmlFile, Collection $tempEntryFiles): void
    {
        $this->addImsManifestToZip($zip, $tempXmlFile);
        $this->addReturnFileToZip($zip);
        $this->addTempEntryFilesToZip($zip, $tempEntryFiles);
    }

    protected function addImsManifestToZip(ArchiveHelper $zip, TempFileInterface $tempXmlFile): void
    {
        $zip->addFile($tempXmlFile->getFilePath(), 'imsmanifest.xml');
    }

    protected function addReturnFileToZip(ArchiveHelper $zip): void
    {
        $returnFileContents = View::make('Scorm/return')->render();
        $zip->addFileFromString('return.html', $returnFileContents);
    }

    protected function addTempEntryFilesToZip(ArchiveHelper $zip, Collection $tempEntryFiles): void
    {
        $tempEntryFiles->each(function (TempFileInterface $entryFile) use ($zip) {
            $zip->addFile($entryFile->getFilePath(), $entryFile->getFileName());
        });
    }

    public function setClient(Client $client = null): ConnectorArchiveService
    {
        $this->client = $client;
        return $this;
    }

    public function setCourse(Course $course): ConnectorArchiveService
    {
        $this->course = $course;
        return $this;
    }

    public function setIdentifier(int $id = null): ConnectorArchiveService
    {
        $this->identifier = $id;
        return $this;
    }
}
