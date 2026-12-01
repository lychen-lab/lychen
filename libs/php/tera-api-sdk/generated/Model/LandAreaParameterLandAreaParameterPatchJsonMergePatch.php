<?php

namespace Lychen\TeraApiSdk\Generated\Model;

use Lychen\TeraApiSdk\Generated\Runtime\AdditionalAndPatternProperties;
use Lychen\TeraApiSdk\Generated\Runtime\AdditionalPropertiesInterface;
class LandAreaParameterLandAreaParameterPatchJsonMergePatch implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var bool
     */
    public bool $aboveGround;
    /**
     * @var int|null
     */
    public ?int $width;
    /**
     * @var int|null
     */
    public ?int $length;
    public function definedProperties(): array
    {
        return ['aboveGround' => 'aboveGround', 'width' => 'width', 'length' => 'length'];
    }
}