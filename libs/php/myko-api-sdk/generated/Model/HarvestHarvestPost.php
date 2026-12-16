<?php

namespace Lychen\MykoApiSdk\Generated\Model;

use Lychen\MykoApiSdk\Generated\Runtime\AdditionalAndPatternProperties;
use Lychen\MykoApiSdk\Generated\Runtime\AdditionalPropertiesInterface;
class HarvestHarvestPost implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var string
     */
    public string $mushroomLog;
    /**
     * @var \DateTime
     */
    public \DateTime $harvestedAt;
    /**
     * @var int
     */
    public int $weightGrams;
    /**
     * @var string|null
     */
    public ?string $notes;
    public function definedProperties(): array
    {
        return ['mushroomLog' => 'mushroomLog', 'harvestedAt' => 'harvestedAt', 'weightGrams' => 'weightGrams', 'notes' => 'notes'];
    }
}