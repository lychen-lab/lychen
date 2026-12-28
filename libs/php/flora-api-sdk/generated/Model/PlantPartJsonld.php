<?php

namespace Lychen\FloraApiSdk\Generated\Model;

use Lychen\FloraApiSdk\Generated\Runtime\AdditionalAndPatternProperties;
use Lychen\FloraApiSdk\Generated\Runtime\AdditionalPropertiesInterface;
class PlantPartJsonld implements AdditionalPropertiesInterface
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
     * @var string
     */
    public string $plant;
    /**
     * @var string
     */
    public string $part;
    /**
     * @var bool
     */
    public bool $consumable = false;
    /**
     * @var list<string>
     */
    public array $consumptionMethods;
    /**
     * @var \DateTime
     */
    public \DateTime $createdAt;
    /**
     * @var \DateTime
     */
    public \DateTime $updatedAt;
    /**
     * @var string
     */
    public string $uuid;
    public function definedProperties(): array
    {
        return ['context' => '@context', 'id' => '@id', 'type' => '@type', 'plant' => 'plant', 'part' => 'part', 'consumable' => 'consumable', 'consumptionMethods' => 'consumptionMethods', 'createdAt' => 'createdAt', 'updatedAt' => 'updatedAt', 'uuid' => 'uuid'];
    }
}