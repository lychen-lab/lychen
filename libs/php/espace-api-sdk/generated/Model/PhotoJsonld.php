<?php

namespace Lychen\EspaceApiSdk\Generated\Model;

use Lychen\EspaceApiSdk\Generated\Runtime\AdditionalAndPatternProperties;
use Lychen\EspaceApiSdk\Generated\Runtime\AdditionalPropertiesInterface;
class PhotoJsonld implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var string
     */
    public string $uuid;
    /**
     * @var string
     */
    public string $url;
    public function definedProperties(): array
    {
        return ['uuid' => 'uuid', 'url' => 'url'];
    }
}