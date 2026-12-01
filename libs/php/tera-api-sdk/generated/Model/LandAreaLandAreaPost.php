<?php

namespace Lychen\TeraApiSdk\Generated\Model;

use Lychen\TeraApiSdk\Generated\Runtime\AdditionalAndPatternProperties;
use Lychen\TeraApiSdk\Generated\Runtime\AdditionalPropertiesInterface;
class LandAreaLandAreaPost implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var string
     */
    public string $land;
    /**
     * @var string
     */
    public string $name;
    /**
     * @var string|null
     */
    public ?string $description;
    /**
     * @var string
     */
    public string $kind = 'open_soil';
    public function definedProperties(): array
    {
        return ['land' => 'land', 'name' => 'name', 'description' => 'description', 'kind' => 'kind'];
    }
}