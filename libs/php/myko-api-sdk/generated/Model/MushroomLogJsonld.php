<?php

namespace Lychen\MykoApiSdk\Generated\Model;

use Lychen\MykoApiSdk\Generated\Runtime\AdditionalAndPatternProperties;
use Lychen\MykoApiSdk\Generated\Runtime\AdditionalPropertiesInterface;
class MushroomLogJsonld implements AdditionalPropertiesInterface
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
    public ?string $label;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $cutAt;
    /**
     * @var int|null
     */
    public ?int $diameterCm;
    /**
     * @var int|null
     */
    public ?int $lengthCm;
    /**
     * @var string|null
     */
    public ?string $notes;
    /**
     * @var string|null
     */
    public ?string $state;
    /**
     * ManyToOne: the uuid of the log's zone.
     *
     * @var string|null
     */
    public ?string $zone;
    /**
     * ManyToOne: the uuid of the log's wood species, if known.
     *
     * @var string|null
     */
    public ?string $woodSpecies;
    /**
     * OneToOne: the uuid of the log's inoculation, null until it is inoculated. Read-only:
     * POST /api/inoculations creates it.
     *
     * @var string|null
     */
    public ?string $inoculation;
    /**
     * The uuid of the strain of the log's inoculation, null until it is inoculated. Read-only.
     *
     * @var string|null
     */
    public ?string $strain;
    /**
     * The sum of the weights of the log's harvests, in grams. Read-only.
     *
     * @var int
     */
    public int $totalHarvestedGrams = 0;
    /**
     * The number of the log's harvests. Read-only.
     *
     * @var int
     */
    public int $harvestCount = 0;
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
        return ['context' => '@context', 'id' => '@id', 'type' => '@type', 'label' => 'label', 'cutAt' => 'cutAt', 'diameterCm' => 'diameterCm', 'lengthCm' => 'lengthCm', 'notes' => 'notes', 'state' => 'state', 'zone' => 'zone', 'woodSpecies' => 'woodSpecies', 'inoculation' => 'inoculation', 'strain' => 'strain', 'totalHarvestedGrams' => 'totalHarvestedGrams', 'harvestCount' => 'harvestCount', 'uuid' => 'uuid', 'createdAt' => 'createdAt', 'updatedAt' => 'updatedAt'];
    }
}