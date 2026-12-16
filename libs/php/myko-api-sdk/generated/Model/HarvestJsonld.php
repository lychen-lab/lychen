<?php

namespace Lychen\MykoApiSdk\Generated\Model;

use Lychen\MykoApiSdk\Generated\Runtime\AdditionalAndPatternProperties;
use Lychen\MykoApiSdk\Generated\Runtime\AdditionalPropertiesInterface;
class HarvestJsonld implements AdditionalPropertiesInterface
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
     * ManyToOne: the uuid of the harvested mushroom log.
     *
     * @var string|null
     */
    public ?string $mushroomLog;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $harvestedAt;
    /**
     * @var int|null
     */
    public ?int $weightGrams;
    /**
     * @var string|null
     */
    public ?string $notes;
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
        return ['context' => '@context', 'id' => '@id', 'type' => '@type', 'mushroomLog' => 'mushroomLog', 'harvestedAt' => 'harvestedAt', 'weightGrams' => 'weightGrams', 'notes' => 'notes', 'uuid' => 'uuid', 'createdAt' => 'createdAt', 'updatedAt' => 'updatedAt'];
    }
}