<?php

namespace Lychen\EspaceApiSdk\Generated\Model;

use Lychen\EspaceApiSdk\Generated\Runtime\AdditionalAndPatternProperties;
use Lychen\EspaceApiSdk\Generated\Runtime\AdditionalPropertiesInterface;
class AreaActivityAreaActivityPatchJsonMergePatch implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var string|null
     */
    public ?string $code;
    /**
     * @var string|null
     */
    public ?string $uuid;
    public function definedProperties(): array
    {
        return ['code' => 'code', 'uuid' => 'uuid'];
    }
}