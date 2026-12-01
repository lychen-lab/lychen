<?php

namespace Lychen\FloraApiSdk\Generated\Model;

use Lychen\FloraApiSdk\Generated\Runtime\AdditionalAndPatternProperties;
use Lychen\FloraApiSdk\Generated\Runtime\AdditionalPropertiesInterface;
class SeedLotSeedLotPost implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var string
     */
    public string $variety;
    /**
     * @var int|null
     */
    public ?int $harvestYear;
    /**
     * @var int
     */
    public int $quantityInGrams = 0;
    /**
     * @var string
     */
    public string $seedLibrary;
    /**
     * @var list<string>
     */
    public array $characteristics;
    public function definedProperties(): array
    {
        return ['variety' => 'variety', 'harvestYear' => 'harvestYear', 'quantityInGrams' => 'quantityInGrams', 'seedLibrary' => 'seedLibrary', 'characteristics' => 'characteristics'];
    }
}