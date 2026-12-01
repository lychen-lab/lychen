<?php

namespace Lychen\TeraApiSdk\Generated\Model;

use Lychen\TeraApiSdk\Generated\Runtime\AdditionalAndPatternProperties;
use Lychen\TeraApiSdk\Generated\Runtime\AdditionalPropertiesInterface;
class LandMemberInvitationLandMemberInvitationPatchJsonMergePatch implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var list<string>|null
     */
    public ?array $landRoles;
    public function definedProperties(): array
    {
        return ['landRoles' => 'landRoles'];
    }
}