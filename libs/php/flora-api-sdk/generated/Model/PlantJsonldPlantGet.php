<?php

namespace Lychen\FloraApiSdk\Generated\Model;

use Lychen\FloraApiSdk\Generated\Runtime\AdditionalAndPatternProperties;
use Lychen\FloraApiSdk\Generated\Runtime\AdditionalPropertiesInterface;
class PlantJsonldPlantGet implements AdditionalPropertiesInterface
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
    public string $name;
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
     * @var \DateTime
     */
    public \DateTime $createdAt;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $updatedAt;
    /**
     * @var string
     */
    public string $ulid;
    public function definedProperties(): array
    {
        return ['context' => '@context', 'id' => '@id', 'type' => '@type', 'name' => 'name', 'melliferous' => 'melliferous', 'medicinal' => 'medicinal', 'createdAt' => 'createdAt', 'updatedAt' => 'updatedAt', 'ulid' => 'ulid'];
    }
}