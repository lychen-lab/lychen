<?php

namespace Lychen\MykoApiSdk\Generated\Model;

use Lychen\MykoApiSdk\Generated\Runtime\AdditionalAndPatternProperties;
use Lychen\MykoApiSdk\Generated\Runtime\AdditionalPropertiesInterface;
class MushroomLogMushroomLogPatchJsonMergePatch implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var string
     */
    public string $zone;
    /**
     * @var string
     */
    public string $label;
    /**
     * @var string|null
     */
    public ?string $woodSpecies;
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
    public function definedProperties(): array
    {
        return ['zone' => 'zone', 'label' => 'label', 'woodSpecies' => 'woodSpecies', 'cutAt' => 'cutAt', 'diameterCm' => 'diameterCm', 'lengthCm' => 'lengthCm', 'notes' => 'notes'];
    }
}