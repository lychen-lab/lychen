<?php

namespace Lychen\TeraApiSdk\Generated\Model;

use Lychen\TeraApiSdk\Generated\Runtime\AdditionalAndPatternProperties;
use Lychen\TeraApiSdk\Generated\Runtime\AdditionalPropertiesInterface;
class LandMemberInvitationJsonld implements AdditionalPropertiesInterface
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
     * @var string
     */
    public string $state;
    /**
     * @var string|null
     */
    public ?string $email;
    /**
     * @var string|null
     */
    public ?string $land;
    /**
     * The name of the land, for the invitee, who is not a member of it yet.
     *
     * @var string|null
     */
    public ?string $landName;
    /**
     * @var list<string>
     */
    public array $landRoles;
    /**
     * @var list<string>
     */
    public array $landRoleNames;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $acceptedAt;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $refusedAt;
    /**
     * @var string|null
     */
    public ?string $uuid;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $createdAt;
    public function definedProperties(): array
    {
        return ['context' => '@context', 'id' => '@id', 'type' => '@type', 'state' => 'state', 'email' => 'email', 'land' => 'land', 'landName' => 'landName', 'landRoles' => 'landRoles', 'landRoleNames' => 'landRoleNames', 'acceptedAt' => 'acceptedAt', 'refusedAt' => 'refusedAt', 'uuid' => 'uuid', 'createdAt' => 'createdAt'];
    }
}