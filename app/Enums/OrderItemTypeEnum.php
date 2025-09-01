<?php

namespace App\Enums;

use App\Traits\Enums\QueryableEnum;

enum OrderItemTypeEnum: string
{
    use QueryableEnum;

    case PLATFORM = 'platform_licence';
    case BUNDLE = 'course_bundle';
    case COURSE = 'single_course';
}
