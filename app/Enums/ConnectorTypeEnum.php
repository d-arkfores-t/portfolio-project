<?php

namespace App\Enums;

use App\Traits\Enums\QueryableEnum;

enum ConnectorTypeEnum: string
{
    use QueryableEnum;

    case PREDEFINED = 'predefined';
    case CUSTOM = 'custom';
}
