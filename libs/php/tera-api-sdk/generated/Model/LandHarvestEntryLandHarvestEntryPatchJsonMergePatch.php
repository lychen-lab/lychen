<?php

namespace Lychen\TeraApiSdk\Generated\Model;

use Lychen\TeraApiSdk\Generated\Runtime\AdditionalAndPatternProperties;
use Lychen\TeraApiSdk\Generated\Runtime\AdditionalPropertiesInterface;
class LandHarvestEntryLandHarvestEntryPatchJsonMergePatch implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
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
     * @var string
     */
    public string $plantId;
    public function definedProperties(): array
    {
        return ['weight' => 'weight', 'notes' => 'notes', 'harvestedAt' => 'harvestedAt', 'quality' => 'quality', 'plantId' => 'plantId'];
    }
}