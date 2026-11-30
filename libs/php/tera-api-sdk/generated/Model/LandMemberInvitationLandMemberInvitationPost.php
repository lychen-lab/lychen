<?php

namespace Lychen\TeraApiSdk\Generated\Model;

use Lychen\TeraApiSdk\Generated\Runtime\AdditionalAndPatternProperties;
use Lychen\TeraApiSdk\Generated\Runtime\AdditionalPropertiesInterface;
class LandMemberInvitationLandMemberInvitationPost implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var string
     */
    public string $land;
    /**
     * @var string
     */
    public string $email;
    /**
     * @var list<string>
     */
    public array $landRoles;
    public function definedProperties(): array
    {
        return ['land' => 'land', 'email' => 'email', 'landRoles' => 'landRoles'];
    }
}