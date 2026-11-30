<?php

namespace Lychen\TeraApiSdk\Generated\Model;

use Lychen\TeraApiSdk\Generated\Runtime\AdditionalAndPatternProperties;
use Lychen\TeraApiSdk\Generated\Runtime\AdditionalPropertiesInterface;
class AddressAddressPatchJsonMergePatch implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var string
     */
    public string $streetLine;
    /**
     * @var string
     */
    public string $postalCode;
    /**
     * @var string
     */
    public string $city;
    /**
     * @var string
     */
    public string $countryCode;
    public function definedProperties(): array
    {
        return ['streetLine' => 'streetLine', 'postalCode' => 'postalCode', 'city' => 'city', 'countryCode' => 'countryCode'];
    }
}