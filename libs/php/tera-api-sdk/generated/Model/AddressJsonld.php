<?php

namespace Lychen\TeraApiSdk\Generated\Model;

use Lychen\TeraApiSdk\Generated\Runtime\AdditionalAndPatternProperties;
use Lychen\TeraApiSdk\Generated\Runtime\AdditionalPropertiesInterface;
class AddressJsonld implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var string|HydraItemBaseSchemaContextOneOf1
     */
    public $context;
    /**
     * @var string
     */
    public string $id;
    /**
     * @var string
     */
    public string $type;
    /**
     * @var string|null
     */
    public ?string $streetLine;
    /**
     * @var string|null
     */
    public ?string $postalCode;
    /**
     * @var string|null
     */
    public ?string $city;
    /**
     * ISO 3166-1 alpha-2.
     *
     * @var string|null
     */
    public ?string $countryCode;
    /**
     * @var string|null
     */
    public ?string $uuid;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $createdAt;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $updatedAt;
    public function definedProperties(): array
    {
        return ['context' => '@context', 'id' => '@id', 'type' => '@type', 'streetLine' => 'streetLine', 'postalCode' => 'postalCode', 'city' => 'city', 'countryCode' => 'countryCode', 'uuid' => 'uuid', 'createdAt' => 'createdAt', 'updatedAt' => 'updatedAt'];
    }
}