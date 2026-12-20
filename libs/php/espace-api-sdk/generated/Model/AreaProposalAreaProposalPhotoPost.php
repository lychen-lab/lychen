<?php

namespace Lychen\EspaceApiSdk\Generated\Model;

use Lychen\EspaceApiSdk\Generated\Runtime\AdditionalAndPatternProperties;
use Lychen\EspaceApiSdk\Generated\Runtime\AdditionalPropertiesInterface;
class AreaProposalAreaProposalPhotoPost implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var string
     */
    public string $contentType;
    /**
     * In bytes.
     *
     * @var int
     */
    public int $size;
    public function definedProperties(): array
    {
        return ['contentType' => 'contentType', 'size' => 'size'];
    }
}