<?php

namespace Lychen\EspaceApiSdk\Generated\Model;

use Lychen\EspaceApiSdk\Generated\Runtime\AdditionalAndPatternProperties;
use Lychen\EspaceApiSdk\Generated\Runtime\AdditionalPropertiesInterface;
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