<?php

namespace Lychen\TeraApiSdk\Generated\Model;

use Lychen\TeraApiSdk\Generated\Runtime\AdditionalAndPatternProperties;
use Lychen\TeraApiSdk\Generated\Runtime\AdditionalPropertiesInterface;
class PlantJsonld implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var string|HydraItemBaseSchemaContextOneOf1
     */
    public $context;
    /**
     * @var string
     */
    public string $id;
    /**
     * @var string
     */
    public string $type;
    /**
     * @var string
     */
    public string $uuid;
    /**
     * @var string
     */
    public string $name;
    /**
     * @var bool
     */
    public bool $melliferous;
    /**
     * @var bool
     */
    public bool $medicinal;
    public function definedProperties(): array
    {
        return ['context' => '@context', 'id' => '@id', 'type' => '@type', 'uuid' => 'uuid', 'name' => 'name', 'melliferous' => 'melliferous', 'medicinal' => 'medicinal'];
    }
}