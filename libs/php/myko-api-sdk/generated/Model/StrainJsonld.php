<?php

namespace Lychen\MykoApiSdk\Generated\Model;

use Lychen\MykoApiSdk\Generated\Runtime\AdditionalAndPatternProperties;
use Lychen\MykoApiSdk\Generated\Runtime\AdditionalPropertiesInterface;
class StrainJsonld implements AdditionalPropertiesInterface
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
    public ?string $name;
    /**
     * @var string|null
     */
    public ?string $supplier;
    /**
     * @var string|null
     */
    public ?string $notes;
    /**
     * ManyToOne: the uuid of the strain's fungus species.
     *
     * @var string|null
     */
    public ?string $fungusSpecies;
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
        return ['context' => '@context', 'id' => '@id', 'type' => '@type', 'name' => 'name', 'supplier' => 'supplier', 'notes' => 'notes', 'fungusSpecies' => 'fungusSpecies', 'uuid' => 'uuid', 'createdAt' => 'createdAt', 'updatedAt' => 'updatedAt'];
    }
}