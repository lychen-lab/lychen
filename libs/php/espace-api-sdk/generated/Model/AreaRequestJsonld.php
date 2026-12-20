<?php

namespace Lychen\EspaceApiSdk\Generated\Model;

use Lychen\EspaceApiSdk\Generated\Runtime\AdditionalAndPatternProperties;
use Lychen\EspaceApiSdk\Generated\Runtime\AdditionalPropertiesInterface;
class AreaRequestJsonld implements AdditionalPropertiesInterface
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
    public ?string $title;
    /**
     * @var string|null
     */
    public ?string $description;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $archivedAt;
    /**
     * Why moderation sent the listing back. Only ever set on a draft, which nobody but
     * its owner can read (AreaVisibilityExtension), and cleared when it is submitted again.
     *
     * @var string|null
     */
    public ?string $rejectionReason;
    /**
     * @var int|null
     */
    public ?int $minimalSurfaceRequested;
    /**
     * @var string|null
     */
    public ?string $city;
    /**
     * @var string|null
     */
    public ?string $requesterFirstName;
    /**
     * @var string|null
     */
    public ?string $requesterLastName;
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
    /**
     * @var list<string>
     */
    public array $activities;
    public function definedProperties(): array
    {
        return ['context' => '@context', 'id' => '@id', 'type' => '@type', 'title' => 'title', 'description' => 'description', 'archivedAt' => 'archivedAt', 'rejectionReason' => 'rejectionReason', 'minimalSurfaceRequested' => 'minimalSurfaceRequested', 'city' => 'city', 'requesterFirstName' => 'requesterFirstName', 'requesterLastName' => 'requesterLastName', 'uuid' => 'uuid', 'createdAt' => 'createdAt', 'place' => 'place', 'activities' => 'activities'];
    }
}