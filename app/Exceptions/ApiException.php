<?php

namespace App\Exceptions;

use Exception;
use Log;

class ApiException extends Exception
{
    public static function log(Exception $exception, array $ctx): void
    {
        $ctx = ['location' => __METHOD__] + $ctx;
        Log::channel('request-errors')->error(
            $exception->getCode() . ' error: ' . $exception->getMessage(),
            $ctx
        );
    }
}
