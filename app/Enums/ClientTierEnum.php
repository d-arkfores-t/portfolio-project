<?php

namespace App\Enums;

use App\Traits\Enums\QueryableEnum;

enum ClientTierEnum: string
{
    use QueryableEnum;

    case TIER_1 = 'tier_1';
    case TIER_2 = 'tier_2';
    case TIER_3 = 'tier_3';
    case TIER_4 = 'tier_4';
}
