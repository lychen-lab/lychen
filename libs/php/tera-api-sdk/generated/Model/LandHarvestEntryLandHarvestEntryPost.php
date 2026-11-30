<?php

namespace Lychen\TeraApiSdk\Generated\Model;

use Lychen\TeraApiSdk\Generated\Runtime\AdditionalAndPatternProperties;
use Lychen\TeraApiSdk\Generated\Runtime\AdditionalPropertiesInterface;
class LandHarvestEntryLandHarvestEntryPost implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var string
     */
    public string $land;
    /**
     * @var int
     */
    public int $weight;
    /**
     * @var iterable<string, mixed>
     */
    public iterable $notes;
    /**
     * @var \DateTime
     */
    public \DateTime $harvestedAt;
    /**
     * @var string
     */
    public string $quality;
    /**
     * The uuid of the plant in Flora's catalogue.
     *
     * @var string
     */
    public string $plantId;
    public function definedProperties(): array
    {
        return ['land' => 'land', 'weight' => 'weight', 'notes' => 'notes', 'harvestedAt' => 'harvestedAt', 'quality' => 'quality', 'plantId' => 'plantId'];
    }
}