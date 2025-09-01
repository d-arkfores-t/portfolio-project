<?php

namespace App\Models;

use App\Enums\LicenceTypeEnum;
use Illuminate\Support\Carbon;
use InvalidArgumentException;

class AccessLicence extends Licence
{
    const VALIDITY_MONTHS = 6;

    /**
     * Authenticate the licence
     *
     * @param int $courseId
     * @return bool
     */
    public function authenticate(int $courseId): bool
    {
        return $this->end_date > now()
        && $this->activated !== null
        && $this->activated <= now()
        && $this->course_id === $courseId;
    }

    public function activate(string $userId, array $params = []): bool
    {
        if (key_exists('course_id', $params)) {
            $this->course_id = $params['course_id'];
            $this->type = LicenceTypeEnum::ACCESS->value;
            $this->end_date = self::determineValidityEndDate()->toDateTimeString();
            return parent::activate($userId, $params);
        }

        return false;
    }

    public function assign(string $userId, array $params = []): string
    {
        if (key_exists('course_id', $params)) {
            $this->course_id = $params['course_id'];
            $this->type = LicenceTypeEnum::ACCESS->value;
            $this->end_date = self::determineValidityEndDate()->toDateTimeString();
            return parent::assign($userId, $params);
        }

        return false;
    }

    protected static function determineValidityEndDate(): Carbon
    {
        return Carbon::now()->addMonths(self::VALIDITY_MONTHS);
    }
}
