<?php

namespace App\Enums;

use App\Traits\Enums\QueryableEnum;

enum MoodleCourseFieldMapEnum: string
{
    use QueryableEnum;

    case NAME = 'fullname';
    case SHORT_NAME = 'shortname';
    case CATEGORY_ID = 'categoryid';
}
