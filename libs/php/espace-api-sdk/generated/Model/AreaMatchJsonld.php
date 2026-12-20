<?php

namespace Lychen\EspaceApiSdk\Generated\Model;

use Lychen\EspaceApiSdk\Generated\Runtime\AdditionalAndPatternProperties;
use Lychen\EspaceApiSdk\Generated\Runtime\AdditionalPropertiesInterface;
class AreaMatchJsonld implements AdditionalPropertiesInterface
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
     * @var string|null
     */
    public ?string $proposalId;
    /**
     * @var string|null
     */
    public ?string $proposalTitle;
    /**
     * @var string|null
     */
    public ?string $proposalCity;
    /**
     * The requester's request it answers, if any.
     *
     * @var string|null
     */
    public ?string $requestId;
    /**
     * The requester's first words, visible from the request on.
     *
     * @var string|null
     */
    public ?string $introduction;
    /**
     * Unanswered by then, the request expires.
     *
     * @var \DateTime|null
     */
    public ?\DateTime $respondBy;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $answeredAt;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $endedAt;
    /**
     * @var string|null
     */
    public ?string $requesterFirstName;
    /**
     * @var string|null
     */
    public ?string $ownerFirstName;
    /**
     * The latest message of the conversation, up to 140 characters: a list's preview.
     *
     * @var string|null
     */
    public ?string $lastMessage;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $lastMessageAt;
    /**
     * The user's side of the contact: `owner` (of the proposal) or `requester`.
     *
     * @var string|null
     */
    public ?string $myRole;
    /**
     * How many of the other party's messages the user has not read.
     *
     * @var int|null
     */
    public ?int $unreadMessages;
    /**
     * @var string|null
     */
    public ?string $uuid;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $createdAt;
    /**
     * @var string|null
     */
    public ?string $place;
    public function definedProperties(): array
    {
        return ['context' => '@context', 'id' => '@id', 'type' => '@type', 'proposalId' => 'proposalId', 'proposalTitle' => 'proposalTitle', 'proposalCity' => 'proposalCity', 'requestId' => 'requestId', 'introduction' => 'introduction', 'respondBy' => 'respondBy', 'answeredAt' => 'answeredAt', 'endedAt' => 'endedAt', 'requesterFirstName' => 'requesterFirstName', 'ownerFirstName' => 'ownerFirstName', 'lastMessage' => 'lastMessage', 'lastMessageAt' => 'lastMessageAt', 'myRole' => 'myRole', 'unreadMessages' => 'unreadMessages', 'uuid' => 'uuid', 'createdAt' => 'createdAt', 'place' => 'place'];
    }
}