<?php

namespace App\Helpers;


use App\Exceptions\ApiException;
use Exception;
use Illuminate\Support\Collection;
//TODO: Convert to Facade
class FormatHelper
{
    public static function snakeToTitle(string $content): string
    {
        return ucwords(str_replace('_', ' ', $content));
    }

    public static function stringToSqlDate(string $date): string
    {
        return date("Y-m-d H:i:s", strtotime($date));
    }

    /**
     * Using an Enum for a field map, remap the keys in a Collection class.
     *
     * NOTE: the Enum must contain all keys in the Collection
     *
     * @param string $enumTemplate
     * @param Collection $collection
     * @return Collection
     * @throws Exception
     */
    public static function remapCollectionKeys(string $enumTemplate, Collection $collection): Collection
    {
        if (!enum_exists($enumTemplate)) {
            throw new Exception('The provided class-reference is not a valid Enum.', 500);
        }
        return $collection->mapWithKeys(function(string $item, string $key) use ($enumTemplate) {
            $enumValue = strtoupper($key);
            $const = constant("$enumTemplate::$enumValue");
            return [$const->value => $item];
        });
    }

    /**
     * Get https base url from a url string if possible
     *
     * Returns null if not possible
     *
     * @param string $url
     * @return null|string
     */
    public static function getHttpsBaseUrlFromUrl(string $url): ?string
    {
        $parsed = parse_url($url);
        if (UtilityHelper::keyNotEmpty('host', $parsed)) {
            return 'https://' . $parsed['host'];
        }

        return null;
    }
}
