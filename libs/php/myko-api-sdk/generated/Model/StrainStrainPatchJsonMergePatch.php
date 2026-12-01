<?php

namespace Lychen\MykoApiSdk\Generated\Model;

use Lychen\MykoApiSdk\Generated\Runtime\AdditionalAndPatternProperties;
use Lychen\MykoApiSdk\Generated\Runtime\AdditionalPropertiesInterface;
class StrainStrainPatchJsonMergePatch implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var string
     */
    public string $fungusSpecies;
    /**
     * @var string
     */
    public string $name;
    /**
     * @var string|null
     */
    public ?string $supplier;
    /**
     * @var string|null
     */
    public ?string $notes;
    public function definedProperties(): array
    {
        return ['fungusSpecies' => 'fungusSpecies', 'name' => 'name', 'supplier' => 'supplier', 'notes' => 'notes'];
    }
}