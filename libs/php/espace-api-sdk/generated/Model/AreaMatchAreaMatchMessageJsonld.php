<?php

namespace Lychen\EspaceApiSdk\Generated\Model;

use Lychen\EspaceApiSdk\Generated\Runtime\AdditionalAndPatternProperties;
use Lychen\EspaceApiSdk\Generated\Runtime\AdditionalPropertiesInterface;
class AreaMatchAreaMatchMessageJsonld implements AdditionalPropertiesInterface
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
    public ?string $matchId;
    /**
     * Plain text: show it as text, never as HTML.
     *
     * @var string|null
     */
    public ?string $content;
    /**
     * When the other party read it.
     *
     * @var \DateTime|null
     */
    public ?\DateTime $readAt;
    /**
     * @var string|null
     */
    public ?string $authorFirstName;
    /**
     * Whether the user wrote it.
     *
     * @var bool|null
     */
    public ?bool $mine;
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
        return ['context' => '@context', 'id' => '@id', 'type' => '@type', 'matchId' => 'matchId', 'content' => 'content', 'readAt' => 'readAt', 'authorFirstName' => 'authorFirstName', 'mine' => 'mine', 'uuid' => 'uuid', 'createdAt' => 'createdAt'];
    }
}