<?php

namespace App\Services;

use App\Enums\ConnectorTypeEnum;
use App\Events\BundleLicenceActivationFailedEvent;
use App\Events\CourseAccessDeniedEvent;
use App\Events\CourseLicenceActivationFailedEvent;
use App\Exceptions\ApiException;
use App\Helpers\RequestHelper;
use App\Models\Bundle;
use App\Models\Connector;
use App\Models\Course;
use App\Models\ExemptClientEmailAddress;
use App\Models\Licence;
use App\Models\OrderItem;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class LicenceService
{
    protected Licence $licence;

    public function __construct(Licence $licence)
    {
        $this->licence = $licence;
    }

    /**
     * Get an access-token for a user, in the context of a connector
     *
     * @param Connector $connector
     * @param string $userId
     * @param string $userName
     * @return string
     * @throws ApiException
     */
    public function getTokenFromConnector(Connector $connector, string $userId, string $userName): string
    {
        if ($connector->suspended) {
            throw new ApiException('This connector is currently suspended.', 403);
        }

        $clientUserLicence = $connector->getActiveLicenceForLmsUser($userId);

        $isExempt = ExemptClientEmailAddress::isEmailExemptForClient(
            $connector->client_id,
            $userId
        );

        if (!$isExempt) {
            if (!empty($clientUserLicence)) {
                $licence = $clientUserLicence;
                $token = $licence->updateWithToken();
            } else {
                //No licences found, attempt to assign a new one
                $token = $this->attemptAssignNewLicenceToUser($connector, $userId, $userName);
            }
        } else {
            $token = static::getCurrentExemptToken();
        }

        return $token;
    }

    public function activateLicence(string $userId): bool
    {
        $this->checkUserIsNotEnrolled($userId, $this->licence->orderItem()->first());

        if (!$this->licence->getAttribute('activated')) {
            $licence = $this->licence->activate($userId);
            if ($licence) {
                return true;
            }
        }

        return false;
    }

    public function isUserLicencedForOrderItem(string $userId, OrderItem $orderItem): bool
    {
        $userEnrolled = $orderItem->getCurrentlyEnrolledLicences($userId);

        if ($userEnrolled->isNotEmpty()) {
            return true;
        }

        return false;
    }

    public function enrolUser($userId, OrderItem $orderItem): ?Licence
    {
        $this->checkUserIsNotEnrolled($userId, $orderItem);

        // Find the first non-activated licence
        $licence = $orderItem->getFirstAvailableLicence();

        // If a non-activated licence is found, activate it
        if ($licence && $licence->activate($userId)) {
            return $licence;
        }

        // If no non-activated licence is found, throw error
        throw new ApiException('There are no remaining licences for your Organisation, please contact support.', 403);
    }

    public function checkUserIsNotEnrolled(string $userId, OrderItem $orderItem): void
    {
        $userAllocated = $orderItem->getUsersLicences($userId);

        if ($userAllocated->isNotEmpty()) {
            throw new ApiException('This user already is already enrolled to a licence.', 409);
        }
    }

    public function updateLicenceWithToken($licence): string
    {
        $licence->access_token = Str::random(20);
        $licence->save();

        return $licence->access_token;
    }

    public static function getCurrentExemptToken(): string
    {
        return hash('sha256', now()->format('Y-m-d') . config('app.key'));
    }

    public function getLicence(): Licence
    {
        return $this->licence;
    }

    public function setLicence(Licence $licence): static
    {
        $this->licence = $licence;
        return $this;
    }

    /**
     * Attempt to authenticate a user for a given connector, using associated licences
     *
     * @param Connector $connector
     * @param Collection $clientUserLicences
     * @return bool
     */
    protected function attemptToAuthoriseLicenceForUser(Connector $connector, Collection $clientUserLicences): bool
    {
        $authenticated = false;

        $clientUserLicences->each(function ($licence) use ($connector, &$authenticated) {
            if ($connector->type === ConnectorTypeEnum::PREDEFINED->value && $licence->authenticate()) {
                $authenticated = true;
                return false; // Break the loop
            } else {
                $courseId = $connector->course()->first()->id;
                if ($licence->authenticate($courseId)) {
                    $authenticated = true;
                    return false; // Break the loop
                }
            }
        });

        return $authenticated;
    }

    /**
     * Attempt to assign a licence to a user
     *
     * @param Connector $connector
     * @param string $userId
     * @param string $userName
     * @return string
     * @throws ApiException
     */
    protected function attemptAssignNewLicenceToUser(Connector $connector, string $userId, string $userName): string
    {
        $licence = $connector->getFirstUnactivatedLicence();
        if ($licence) {
            //Returns token if assigned successfully
            return $licence->assign(
                $userId,
                [
                    'course_id' => $connector->course()?->first()?->id,
                    'user_name' => $userName,
                ]
            );
        } else {
            //Otherwise deny access
            RequestHelper::denyCourseAccessToUser(
                $connector,
                $userId,
                $userName,
                'There are no remaining Licences for your Organisation',
                403 //Beware of changing, this is tied to conditional logic in denyAccessToUser()
            );
        }
    }
}
