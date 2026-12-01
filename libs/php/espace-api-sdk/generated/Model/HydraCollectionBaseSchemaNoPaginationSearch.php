<?php

namespace Lychen\EspaceApiSdk\Generated\Model;

use Lychen\EspaceApiSdk\Generated\Runtime\AdditionalAndPatternProperties;
use Lychen\EspaceApiSdk\Generated\Runtime\AdditionalPropertiesInterface;
class HydraCollectionBaseSchemaNoPaginationSearch implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var string
     */
    public string $type;
    /**
     * @var string
     */
    public string $template;
    /**
     * @var string
     */
    public string $variableRepresentation;
    /**
     * @var list<HydraCollectionBaseSchemaNoPaginationSearchMappingItem>
     */
    public array $mapping;
    public function definedProperties(): array
    {
        return ['type' => '@type', 'template' => 'template', 'variableRepresentation' => 'variableRepresentation', 'mapping' => 'mapping'];
    }
}