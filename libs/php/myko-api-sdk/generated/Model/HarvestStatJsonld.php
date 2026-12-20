<?php

namespace Lychen\MykoApiSdk\Generated\Model;

use Lychen\MykoApiSdk\Generated\Runtime\AdditionalAndPatternProperties;
use Lychen\MykoApiSdk\Generated\Runtime\AdditionalPropertiesInterface;
class HarvestStatJsonld implements AdditionalPropertiesInterface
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
    public ?string $key;
    /**
     * @var string|null
     */
    public ?string $label;
    /**
     * @var int
     */
    public int $totalGrams;
    /**
     * @var int
     */
    public int $harvestCount;
    public function definedProperties(): array
    {
        return ['context' => '@context', 'id' => '@id', 'type' => '@type', 'key' => 'key', 'label' => 'label', 'totalGrams' => 'totalGrams', 'harvestCount' => 'harvestCount'];
    }
}