<?php

namespace Lychen\TeraApiSdk\Generated\Model;

use Lychen\TeraApiSdk\Generated\Runtime\AdditionalAndPatternProperties;
use Lychen\TeraApiSdk\Generated\Runtime\AdditionalPropertiesInterface;
class ApiLandMemberInvitationsCheckEmailUnicityGetResponse200 implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var bool
     */
    public bool $isUnique;
    public function definedProperties(): array
    {
        return ['isUnique' => 'isUnique'];
    }
}