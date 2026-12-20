<?php

namespace Lychen\EspaceApiSdk\Generated\Model;

use Lychen\EspaceApiSdk\Generated\Runtime\AdditionalAndPatternProperties;
use Lychen\EspaceApiSdk\Generated\Runtime\AdditionalPropertiesInterface;
class HydraItemBaseSchemaContextOneOf1 implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var string
     */
    public string $vocab;
    /**
     * @var string
     */
    public string $hydra;
    public function definedProperties(): array
    {
        return ['vocab' => '@vocab', 'hydra' => 'hydra'];
    }
}