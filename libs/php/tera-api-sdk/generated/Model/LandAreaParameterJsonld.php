<?php

namespace Lychen\TeraApiSdk\Generated\Model;

use Lychen\TeraApiSdk\Generated\Runtime\AdditionalAndPatternProperties;
use Lychen\TeraApiSdk\Generated\Runtime\AdditionalPropertiesInterface;
class LandAreaParameterJsonld implements AdditionalPropertiesInterface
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
     * @var string|null
     */
    public ?string $landArea;
    /**
     * @var bool|null
     */
    public ?bool $aboveGround;
    /**
     * @var int|null
     */
    public ?int $width;
    /**
     * @var int|null
     */
    public ?int $length;
    /**
     * @var string|null
     */
    public ?string $uuid;
    public function definedProperties(): array
    {
        return ['context' => '@context', 'id' => '@id', 'type' => '@type', 'landArea' => 'landArea', 'aboveGround' => 'aboveGround', 'width' => 'width', 'length' => 'length', 'uuid' => 'uuid'];
    }
}