<?php

namespace App\Enums;

use App\Traits\Enums\QueryableEnum;

enum LicenceTypeEnum: string
{
    use QueryableEnum;

    case BUNDLE = 'bundle';
    case ACCESS = 'access';
}
