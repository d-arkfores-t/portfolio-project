<?php

namespace App\Services;

use App\Contracts\ImsManifestParsingServiceInterface;
use App\Enums\ConnectorTypeEnum;
use App\Exceptions\ApiException;
use App\Helpers\RequestHelper;
use App\Models\Connector;
use App\Models\Course;
use App\Models\Licence;
use App\Models\OrderItem;
use App\Models\UserCourseProgress;
use Illuminate\Contracts\Filesystem\FileNotFoundException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Str;
use Symfony\Component\Mime\MimeTypes;

class ConnectorService
{
    protected ImsManifestParsingServiceInterface $manifestParser;

    public function __construct(ImsManifestParsingServiceInterface $manifestParser)
    {
        $this->manifestParser = $manifestParser;
    }

    public function getConnectors(array $filters = []): Collection
    {
        return Connector::with(['course', 'client:id,name', 'bundle:id,name'])
            ->where($filters)
            ->get()
            ->map(function($connector) {
                //we need to include client name as an inline attribute to allow search & filtering
                $connector->client_name = $connector->client->name;
                return $connector;
            });
    }

    public function getConnectorsByType(ConnectorTypeEnum $type): Collection
    {
        return $this->getConnectors([
            ['type', $type->value]
        ]);
    }

    public function getConnector(int $id): Model
    {
        return Connector::with(['course', 'client', 'bundle'])->find($id);
    }

    public function updateConnector(int $id, array $attrs): bool
    {
        $connector = Connector::findOrFail($id);
        return $connector->update($attrs);
    }

    public function getConnectorOrderItems(int $connectorId): Collection
    {
        return Connector::findOrFail($connectorId)->getRelatedOrders();
    }

    public function createConnector(Collection $attrs): Connector
    {
        $exists = $this->checkForExistingConnector($attrs);

        if ($exists) {
            throw new ApiException('A Connector already exists for this client and course/bundle', 400);
        }

        return Connector::create($attrs->all());
    }

    public function checkConnectorOrderItems(Connector $connector, Collection $orderItems): void
    {
        $relatedId = $connector->course_id ?? $connector->bundle_id;
        $relatedType = $connector->course_id ? 'course' : 'bundle';

        $orderItems->each(function ($orderItemId) use ($relatedId, $relatedType) {
            $orderItem = OrderItem::findOrFail($orderItemId);

            if ($orderItem->courses()->pluck('id')->isEmpty()) {
                $orderItemRelatedIds = $orderItem->bundle()->pluck('id');
            } else {
                $orderItemRelatedIds = $orderItem->courses()->pluck('id');
            }

            $orderItemRelatedType = $orderItem->bundle_id ? 'bundle' : 'course';

            if ($orderItemRelatedIds->search($relatedId) === false || $relatedType !== $orderItemRelatedType) {
                throw new ApiException('Order items must be related to the same bundle or course as the connector', 400);
            }
        });
    }

    /**
     * Get all SCORM packages in the repository
     *
     *  This method retrieves all SCORM packages from the repository directory.
     *
     * @return false|array
     */
    public function getScormPackages(): false|Collection
    {
        return $this->fetchScormPackages('', true);
    }

    public function getModuleNamesForScormPath($scormPath): false|Collection
    {
        $scormPath = Str::finish($scormPath, '/');
        return $this->fetchScormPackages($scormPath)->map(function ($module) {
            return Str::afterLast($module, '/');
        });

    }

    protected function checkForExistingConnector(Collection $attrs): bool
    {
        if ($attrs->get('type') === ConnectorTypeEnum::PREDEFINED->value) {
            return Connector::where(
                $attrs->only('client_id', 'bundle_id')->all()
            )->exists();
        } else {
            return Connector::where(
                $attrs->only('client_id', 'course_id')->all()
            )->exists();
        }
    }

    protected function fetchScormPackages($baseDirectory, $deep = false): false|Collection
    {
        $scormPath = Storage::disk('scorm')->path($baseDirectory);

        $scormDirectories = glob($scormPath . '*', GLOB_ONLYDIR);

        if ($deep) {
            $scormDirectories = array_merge(
                $scormDirectories,
                glob($scormPath . '*/*', GLOB_ONLYDIR),
                glob($scormPath . '*/*/*', GLOB_ONLYDIR),
            );
        }

        $scormDirectories = array_map(function ($directory) {
            return Str::after($directory, 'repository/');
        }, $scormDirectories);

        return collect(array_values($scormDirectories));
    }

    /**
     * Create headers for SCORM asset
     *
     * This method creates headers for a SCORM asset.
     *
     * @param string $assetPath
     * @return array
     */
    public function createHeadersForScormAsset(string $assetPath): array
    {
        // response()->file() was having issues generating correct content-type for assets
        // so we are using Symfony's MimeTypes() to generate correct content-type
        $mimeTypes = new MimeTypes();
        $extension = pathinfo($assetPath, PATHINFO_EXTENSION);
        $contentType = $mimeTypes->getMimeTypes($extension)[0] ?? null;

        return [
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
            'Content-Type' => $contentType
        ];
    }

    /**
     * Get the entry file contents for the connector
     *
     * This method retrieves the entry file contents and adds scripts for the connector.
     *
     * @param string $courseId
     * @param string $clientId
     * @param string $lessonId
     * @param string $userId
     * @param string $coursePath
     * @return false|string
     */
    public function GetReceiverContents(string $courseId, string $clientId, string $lessonId, string $userId, string $coursePath): false|string
    {
        $progressData = UserCourseProgress::getProgressData(
            $clientId,
            $courseId,
            $lessonId,
            $userId,
        );

        $html = View::make('Scorm.receiver', [
            'receiverFrameUrl' => "/assets/courses/$courseId/$coursePath",
            'suspendData' => $progressData,
            'suspendEndpoint' => "/api/user-progress/clients/$clientId/courses/$courseId",
        ])->render();

        return $html;
    }

    /**
     * Get the SCORM asset for a course
     *
     * This method retrieves the SCORM asset for a given course and asset path.
     *
     * @param Course $course
     * @param string|null $assetPath
     * @return string
     */
    public function getScormAssetPath(Course $course, string $assetPath = null): string
    {
        $assetPath = $course->scorm_package . "/$assetPath";
        $assetPath = Storage::disk('scorm')->path($assetPath);

        return $assetPath;
    }

    protected function extractModuleName(string $assetPath): string
    {
        return strstr($assetPath, '/', true);
    }

    public function getCachedEntryFileNames(string $manifestPath, bool $fromFilePath = false): Collection
    {
        $cacheKey = 'scorm_entry_file_names_' . md5($manifestPath);
        return Cache::remember($cacheKey, now()->addWeek(), function () use ($manifestPath, $fromFilePath) {
            return $this->getEntryFileNames($manifestPath, $fromFilePath);
        });
    }

    protected function isEntryFile(string $assetPath, Collection $entryFileNames): bool
    {
        return $entryFileNames->contains(function ($value) use ($assetPath) {
            return str_contains($assetPath, $value);
        });
    }

    protected function handleAuthentication(Course $course, string $token, string $lmsUserId): Licence|bool
    {
        if (empty($token) || empty($lmsUserId)) {
            RequestHelper::denyCourseAccessToUser(
                $course,
                $lmsUserId,
                '',
                'Authentication not successful',
                400
            );
        }

        $licence = Licence::getActiveFromDetails($course->id, $lmsUserId, $token);

        if (!empty($licence)) {
            return $licence;
        } else {
            if ($token === LicenceService::getCurrentExemptToken()) {
                return true;
            }

            RequestHelper::denyCourseAccessToUser(
                $course,
                $lmsUserId,
                '',
                "There's an issue with your subscription",
                403 //Beware of changing, this is tied to conditional logic in denyAccessToUser()
            );
        }
    }

    public function authenticateCourseEntryFile(Course $course, string $assetPath, string $token = null, string $lmsUserId = null): Licence|bool
    {
        $module = $this->extractModuleName($assetPath);
        $entryFileNames = $this->getCachedEntryFileNames("$course->scorm_package/$module/imsmanifest.xml", true);

        if ($this->isEntryFile($assetPath, $entryFileNames)) {
            return $this->handleAuthentication($course, $token, $lmsUserId);
        }

        return false;
    }

    /**
     * Get the entry file name from the XML
     *
     * This method retrieves the entry file name from the XML.
     *
     * @param string $manifest
     * @param bool $fromFilePath
     * @return Collection
     * @throws FileNotFoundException
     */
    public function getEntryFileNames(string $manifest, bool $fromFilePath): Collection
    {
        if ($fromFilePath) {
            if (str_contains($manifest, '/tmp/')) {
                $manifest = file_get_contents($manifest);
            } else {
                $manifest = Storage::disk('scorm')->get($manifest);
            }
        }

        $matches = $this->manifestParser
            ->loadXmlContent($manifest)
            ->getResourcesHrefs();

        return $matches;

    }

    /**
     * Get the SCORM path for a given course
     *
     * This method retrieves the SCORM path for a given course and module.
     *
     * @param string $scormPackage
     * @param string $module
     * @return string
     */
    public function getCourseScormPath(string $scormPackage, string $module): string
    {
        return Storage::disk('scorm')->path("$scormPackage/$module");
    }
}
