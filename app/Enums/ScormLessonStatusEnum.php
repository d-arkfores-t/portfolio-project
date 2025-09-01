<?php

namespace App\Enums;

use App\Traits\Enums\QueryableEnum;

enum ScormLessonStatusEnum: string
{
    use QueryableEnum;

    case NOT_ATTEMPTED = 'not attempted';
    case INCOMPLETE = 'incomplete';
    case COMPLETED = 'completed';
    case FAILED = 'failed';
    case PASSED = 'passed';
    case UNKNOWN = 'unknown';
    case BROWSED = 'browsed';
}
