<?php

namespace Lychen\FungaApiSdk\Generated\Model;

use Lychen\FungaApiSdk\Generated\Runtime\AdditionalAndPatternProperties;
use Lychen\FungaApiSdk\Generated\Runtime\AdditionalPropertiesInterface;
class HydraItemBaseSchema implements AdditionalPropertiesInterface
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
    public function definedProperties(): array
    {
        return ['context' => '@context', 'id' => '@id', 'type' => '@type'];
    }
}