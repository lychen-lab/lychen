<?php

namespace Lychen\TeraApiSdk\Generated\Model;

use Lychen\TeraApiSdk\Generated\Runtime\AdditionalAndPatternProperties;
use Lychen\TeraApiSdk\Generated\Runtime\AdditionalPropertiesInterface;
class LandLandPost implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var string
     */
    public string $name;
    /**
     * @var int|null
     */
    public ?int $surface;
    /**
     * @var int|null
     */
    public ?int $altitude = 1;
    public function definedProperties(): array
    {
        return ['name' => 'name', 'surface' => 'surface', 'altitude' => 'altitude'];
    }
}