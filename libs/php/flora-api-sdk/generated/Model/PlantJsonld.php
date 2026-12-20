<?php

namespace Lychen\FloraApiSdk\Generated\Model;

use Lychen\FloraApiSdk\Generated\Runtime\AdditionalAndPatternProperties;
use Lychen\FloraApiSdk\Generated\Runtime\AdditionalPropertiesInterface;
class PlantJsonld implements AdditionalPropertiesInterface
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
     * A boolean indicating if the plant is perennial or not
     *
     * @var bool
     */
    public bool $perennial = false;
    /**
     * @var string
     */
    public string $name;
    /**
     * @var string|null
     */
    public ?string $lunarType;
    /**
     * @var string
     */
    public string $species;
    /**
     * @var string
     */
    public string $cultivation;
    /**
     * A boolean indicating if the plant is melliferous (used by bees) or not
     *
     * @var bool
     */
    public bool $melliferous = false;
    /**
     * A boolean indicating if the plant is medicinal or not
     *
     * @var bool
     */
    public bool $medicinal = false;
    /**
     * @var list<string>
     */
    public array $plantParts;
    /**
     * @var list<string>
     */
    public array $soilTypes;
    /**
     * @var \DateTime
     */
    public \DateTime $createdAt;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $updatedAt;
    /**
     * @var int
     */
    public int $id2;
    /**
     * @var string
     */
    public string $ulid;
    public function definedProperties(): array
    {
        return ['context' => '@context', 'id' => '@id', 'type' => '@type', 'perennial' => 'perennial', 'name' => 'name', 'lunarType' => 'lunarType', 'species' => 'species', 'cultivation' => 'cultivation', 'melliferous' => 'melliferous', 'medicinal' => 'medicinal', 'plantParts' => 'plantParts', 'soilTypes' => 'soilTypes', 'createdAt' => 'createdAt', 'updatedAt' => 'updatedAt', 'id2' => 'id', 'ulid' => 'ulid'];
    }
}