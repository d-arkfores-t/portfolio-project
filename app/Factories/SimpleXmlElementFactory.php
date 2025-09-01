<?php

namespace App\Factories;

use SimpleXMLElement;

/**
 * This class is not interfaced as SimpleXmlElement is a PHP built-in class,
 * and we're not likely to mock it or switch it out for another implementation.
 */
class SimpleXmlElementFactory
{
    public function make(string $xmlContent): SimpleXMLElement
    {
        return new SimpleXMLElement($xmlContent);
    }
}
