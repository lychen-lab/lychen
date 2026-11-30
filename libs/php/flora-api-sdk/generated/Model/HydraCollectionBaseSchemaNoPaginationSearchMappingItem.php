<?php

namespace Lychen\FloraApiSdk\Generated\Model;

use Lychen\FloraApiSdk\Generated\Runtime\AdditionalAndPatternProperties;
use Lychen\FloraApiSdk\Generated\Runtime\AdditionalPropertiesInterface;
class HydraCollectionBaseSchemaNoPaginationSearchMappingItem implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var string
     */
    public string $type;
    /**
     * @var string
     */
    public string $variable;
    /**
     * @var string|null
     */
    public ?string $property;
    /**
     * @var bool
     */
    public bool $required;
    public function definedProperties(): array
    {
        return ['type' => '@type', 'variable' => 'variable', 'property' => 'property', 'required' => 'required'];
    }
}