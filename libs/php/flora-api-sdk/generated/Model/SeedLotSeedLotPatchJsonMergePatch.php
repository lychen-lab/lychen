<?php

namespace Lychen\FloraApiSdk\Generated\Model;

use Lychen\FloraApiSdk\Generated\Runtime\AdditionalAndPatternProperties;
use Lychen\FloraApiSdk\Generated\Runtime\AdditionalPropertiesInterface;
class SeedLotSeedLotPatchJsonMergePatch implements AdditionalPropertiesInterface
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
    public int $quantityInGrams;
    /**
     * @var string
     */
    public string $seedLibrary;
    /**
     * Nullable so that an explicit null is accepted, and IsNotNull maps it like an absent
     * property: the characteristics are left as they are. [] is mapped, and unlinks them
     * all. #[UuidExists] skips null too.
     *
     * @var list<string>|null
     */
    public ?array $characteristics;
    public function definedProperties(): array
    {
        return ['variety' => 'variety', 'harvestYear' => 'harvestYear', 'quantityInGrams' => 'quantityInGrams', 'seedLibrary' => 'seedLibrary', 'characteristics' => 'characteristics'];
    }
}