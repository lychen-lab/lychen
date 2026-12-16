<?php

namespace Lychen\FloraApiSdk\Generated\Model;

use Lychen\FloraApiSdk\Generated\Runtime\AdditionalAndPatternProperties;
use Lychen\FloraApiSdk\Generated\Runtime\AdditionalPropertiesInterface;
class SeedLotJsonld implements AdditionalPropertiesInterface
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
    public ?string $variety;
    /**
     * @var int|null
     */
    public ?int $harvestYear;
    /**
     * @var int|null
     */
    public ?int $quantityInGrams;
    /**
     * ManyToOne: the uuid of the library keeping the lot.
     *
     * @var string|null
     */
    public ?string $seedLibrary;
    /**
     * ManyToMany: the uuids of the lot's characteristics.
     *
     * @var list<string>
     */
    public array $characteristics;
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
    /**
     * @var string|null
     */
    public ?string $state;
    public function definedProperties(): array
    {
        return ['context' => '@context', 'id' => '@id', 'type' => '@type', 'variety' => 'variety', 'harvestYear' => 'harvestYear', 'quantityInGrams' => 'quantityInGrams', 'seedLibrary' => 'seedLibrary', 'characteristics' => 'characteristics', 'uuid' => 'uuid', 'createdAt' => 'createdAt', 'updatedAt' => 'updatedAt', 'state' => 'state'];
    }
}