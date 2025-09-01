<?php

namespace App\Enums;

use App\Traits\Enums\QueryableEnum;

enum ScormConnectorFormatEnum: String
{
    use QueryableEnum;

    case INDIVIDUAL = 'individual';
    case COMBINED = 'combined';
}
