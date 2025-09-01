<?php

namespace App\Enums;

use App\Traits\Enums\QueryableEnum;

enum UserRolesEnum: string
{
    use QueryableEnum;

    case ADMIN = 'admin';
    case LMS_ADMIN = 'lms_admin';
    case DEVOPS = 'devops';
    case CLIENT = 'client';
}
