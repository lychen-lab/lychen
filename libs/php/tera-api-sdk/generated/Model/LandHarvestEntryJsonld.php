<?php

namespace Lychen\TeraApiSdk\Generated\Model;

use Lychen\TeraApiSdk\Generated\Runtime\AdditionalAndPatternProperties;
use Lychen\TeraApiSdk\Generated\Runtime\AdditionalPropertiesInterface;
class LandHarvestEntryJsonld implements AdditionalPropertiesInterface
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
     * In grams.
     *
     * @var int|null
     */
    public ?int $weight;
    /**
     * @var iterable<string, mixed>
     */
    public iterable $notes;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $harvestedAt;
    /**
     * @var string
     */
    public string $quality;
    /**
     * The uuid of the plant in Flora's catalogue.
     *
     * @var string|null
     */
    public ?string $plantId;
    /**
     * @var string|null
     */
    public ?string $land;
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
        return ['context' => '@context', 'id' => '@id', 'type' => '@type', 'weight' => 'weight', 'notes' => 'notes', 'harvestedAt' => 'harvestedAt', 'quality' => 'quality', 'plantId' => 'plantId', 'land' => 'land', 'uuid' => 'uuid', 'createdAt' => 'createdAt', 'updatedAt' => 'updatedAt'];
    }
}