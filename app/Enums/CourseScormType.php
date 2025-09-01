<?php

namespace App\Enums;

use App\Traits\Enums\QueryableEnum;

enum CourseScormType: string
{
    use QueryableEnum;

    case LOCAL = 'local';
    case CONNECTOR = 'connector';
}
