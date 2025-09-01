<?php

namespace App\Models;

use App\Enums\LicenceTypeEnum;

class BundleLicence extends Licence
{
    /**
     * Authenticate the licence
     *
     * @return bool
     */
    public function authenticate(): bool
    {
        return $this->end_date > now()
            && $this->activated !== null
            && $this->activated <= now();
    }

    public function activate(string $userId, array $params = []): bool
    {
        $this->type = LicenceTypeEnum::BUNDLE->value;
        return parent::activate($userId);
    }

    public function assign(string $userId, array $params = []): string
    {
        $this->type = LicenceTypeEnum::BUNDLE->value;
        return parent::assign($userId, $params);
    }
}
