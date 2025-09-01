<?php

namespace App\Helpers;

//TODO: Convert to Facade
use Illuminate\Support\Carbon;

class UtilityHelper
{
    public static function keyNotEmpty(int|string $key, $array, $return = false)
    {
        if (is_array($array) && key_exists($key, $array) && !empty($array[$key])) {
            return $array[$key];
        }
        return $return;
    }

    public static function propNotEmpty(string $prop, $object, $return = false)
    {
        if (is_object($object) && property_exists($object, $prop) && !empty($object[$prop])) {
            return $object[$prop];
        }
        return $return;
    }

    public static function addYearToDateString(string $date): string
    {
        return Carbon::parse($date)->addYear()->toDateString();
    }
}
