<?php

namespace Lychen\TeraApiSdk\Generated\Model;

use Lychen\TeraApiSdk\Generated\Runtime\AdditionalAndPatternProperties;
use Lychen\TeraApiSdk\Generated\Runtime\AdditionalPropertiesInterface;
class LandMemberJsonld implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var string|HydraItemBaseSchemaContextOneOf1
     */
    public $context;
    /**
     * @var string
     */
    public string $id;
    /**
     * @var string
     */
    public string $type;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $joinedAt;
    /**
     * @var bool|null
     */
    public ?bool $owner;
    /**
     * @var string|null
     */
    public ?string $land;
    /**
     * @var string|null
     */
    public ?string $personGivenName;
    /**
     * @var string|null
     */
    public ?string $personFamilyName;
    /**
     * @var string|null
     */
    public ?string $landMemberSetting;
    /**
     * @var list<string>
     */
    public array $landRoles;
    /**
     * @var list<string>
     */
    public array $landRoleNames;
    /**
     * Every permission the member's roles grant (an owner may do anything, whatever its roles).
     *
     * @var list<string>
     */
    public array $permissions;
    /**
     * @var string|null
     */
    public ?string $uuid;
    public function definedProperties(): array
    {
        return ['context' => '@context', 'id' => '@id', 'type' => '@type', 'joinedAt' => 'joinedAt', 'owner' => 'owner', 'land' => 'land', 'personGivenName' => 'personGivenName', 'personFamilyName' => 'personFamilyName', 'landMemberSetting' => 'landMemberSetting', 'landRoles' => 'landRoles', 'landRoleNames' => 'landRoleNames', 'permissions' => 'permissions', 'uuid' => 'uuid'];
    }
}