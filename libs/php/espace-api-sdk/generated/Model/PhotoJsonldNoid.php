<?php

namespace Lychen\EspaceApiSdk\Generated\Model;

use Lychen\EspaceApiSdk\Generated\Runtime\AdditionalAndPatternProperties;
use Lychen\EspaceApiSdk\Generated\Runtime\AdditionalPropertiesInterface;
class PhotoJsonldNoid implements AdditionalPropertiesInterface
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