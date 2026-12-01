<?php

namespace Lychen\TeraApiSdk\Generated\Model;

use Lychen\TeraApiSdk\Generated\Runtime\AdditionalAndPatternProperties;
use Lychen\TeraApiSdk\Generated\Runtime\AdditionalPropertiesInterface;
class LandApiKeyLandApiKeyPost implements AdditionalPropertiesInterface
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
     * @var list<string>
     */
    public array $permissions;
    public function definedProperties(): array
    {
        return ['land' => 'land', 'name' => 'name', 'permissions' => 'permissions'];
    }
}