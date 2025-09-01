<?php

namespace App\Http\Repositories;

use App\Enums\MoodleCourseFieldMapEnum;
use App\Exceptions\ApiException;
use App\Helpers\FormatHelper;
use App\Http\Clients\Moodle;
use Exception;
use Illuminate\Support\Collection;

/**
 * TODO: Abstract with interface once logic is complete
 */
class Lms
{
    protected Moodle $moodleClient;

    public function __construct(Moodle $moodleClient)
    {
        $this->setMoodleClient($moodleClient);
    }

    /**
     * Updates the LMS with licences purchased by client
     *
     * Get the details from the order
     * Invoke the webservice to add the number of additional licenses required to the relevant certification
     *
     * @param int $platformId
     * @param string $orderItemId
     * @param int $userCount
     * @return array|string
     * @throws Exception
     */
    public function updatePurchasedLicences(int $platformId, string $orderItemId, int $userCount): array|string
    {
        $params = [
            'moodlewsrestformat' => 'json',
            'lmsid' => $platformId,
            'bundle_code'=> $orderItemId,
            'revised_total_licenses' => $userCount
        ]; //TODO Add other required parameters for call here

        return $this
            ->getMoodleClient()
            ->get('wdt_set_purchased_licenses', $params);
    }


    public function createCourse(string $fullName, string $shortName, int $categoryId): array|string
    {
        $params = [
            'fullname' => $fullName,
            'shortname' => $shortName,
            'categoryid' => $categoryId,
        ];

        return $this
            ->getMoodleClient()
            ->set('local_wdtcourseslisting_course_create_wd', $params);
    }

    public function updateCourse(string $refCode, Collection $fields): array|string
    {
        //TODO: validation for field keys
        try {
            //Convert Model fields to Moodle API fields
            $fields = FormatHelper::remapCollectionKeys(MoodleCourseFieldMapEnum::class, $fields);
            $fields->put('idnumber', $refCode);

            return $this
                ->getMoodleClient()
                ->set('local_wdtcourseslisting_course_update_wd', ['course' => $fields->all()]);
        } catch (Exception $exception) {
            ApiException::log($exception, ['fields' => json_encode($fields)]);
            throw new ApiException('Course update failed: Error communicating with Moodle.', $exception->getCode());
        }
    }

    public function getDomain(): string
    {
        return $this->getMoodleClient()
            ->getRawClient()
            ->getServerAddress();
    }

    public function setDomain(string $url): void
    {
        $this->getMoodleClient()
            ->getRawClient()
            ->setServerAddress($url);
    }

    public function setToken(string $token): void
    {
        $this->getMoodleClient()
            ->getRawClient()
            ->setToken($token);
    }

    /**
     * Updates the LMS with the clients current Product Tier
     *
     * Get the new tier that is requested from the order form
     * Run LMS webservice to set the new Tier
     *
     * @param string $tier
     * @return array|string
     * @throws Exception
     */
    public function updateTier(string $tier): array|string
    {
        $params = array(
            'moodlewsrestformat' => 'json',
            'lmstier' => $tier,
        );

        return $this
            ->getMoodleClient()
            ->get('wdt_set_lms_details', $params);
    }

    /**
     * Configures the LMS HTTP client for current platform.
     *
     * If left empty, fields default to multi-tenant details from env
     *
     * @param string|null $domain
     * @param string|null $token
     * @return void
     */
    public function configure(string $domain = null, string $token = null): void
    {
        $this->getMoodleClient()->configureClient($domain, $token);
    }

    /**
     * @param Moodle $moodleClient
     */
    protected function setMoodleClient(Moodle $moodleClient): void
    {
        $this->moodleClient = $moodleClient;
    }

    /**
     * @return Moodle
     */
    protected function getMoodleClient(): Moodle
    {
        return $this->moodleClient;
    }
}
