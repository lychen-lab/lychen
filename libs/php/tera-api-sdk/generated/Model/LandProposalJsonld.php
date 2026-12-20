<?php

namespace Lychen\TeraApiSdk\Generated\Model;

use Lychen\TeraApiSdk\Generated\Runtime\AdditionalAndPatternProperties;
use Lychen\TeraApiSdk\Generated\Runtime\AdditionalPropertiesInterface;
class LandProposalJsonld implements AdditionalPropertiesInterface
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
     * @var iterable<string, mixed>
     */
    public iterable $description;
    /**
     * @var string
     */
    public string $soilType;
    /**
     * @var string
     */
    public string $orientation;
    /**
     * @var bool|null
     */
    public ?bool $hasParking;
    /**
     * @var bool|null
     */
    public ?bool $hasTools;
    /**
     * @var bool|null
     */
    public ?bool $hasShed;
    /**
     * @var bool|null
     */
    public ?bool $hasWaterPoint;
    /**
     * @var bool|null
     */
    public ?bool $hasIndependentAccess;
    /**
     * @var string|null
     */
    public ?string $gardenState;
    /**
     * @var string
     */
    public string $preferredInteractionMode;
    /**
     * @var string
     */
    public string $gardeningLevel;
    /**
     * @var string
     */
    public string $lookingForGardenerLevel;
    /**
     * @var int|null
     */
    public ?int $gardenTotalSurface;
    /**
     * @var bool|null
     */
    public ?bool $foodSecurityParticipation;
    /**
     * @var list<string>
     */
    public array $sharingConditions;
    /**
     * @var string
     */
    public string $state;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $publishedAt;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $archivedAt;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $expirationDate;
    /**
     * @var string|null
     */
    public ?string $land;
    /**
     * @var string|null
     */
    public ?string $landName;
    /**
     * @var int|null
     */
    public ?int $landSurface;
    /**
     * @var int|null
     */
    public ?int $landAltitude;
    /**
     * @var string|null
     */
    public ?string $landCity;
    /**
     * @var string|null
     */
    public ?string $uuid;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $createdAt;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $updatedAt;
    public function definedProperties(): array
    {
        return ['context' => '@context', 'id' => '@id', 'type' => '@type', 'title' => 'title', 'description' => 'description', 'soilType' => 'soilType', 'orientation' => 'orientation', 'hasParking' => 'hasParking', 'hasTools' => 'hasTools', 'hasShed' => 'hasShed', 'hasWaterPoint' => 'hasWaterPoint', 'hasIndependentAccess' => 'hasIndependentAccess', 'gardenState' => 'gardenState', 'preferredInteractionMode' => 'preferredInteractionMode', 'gardeningLevel' => 'gardeningLevel', 'lookingForGardenerLevel' => 'lookingForGardenerLevel', 'gardenTotalSurface' => 'gardenTotalSurface', 'foodSecurityParticipation' => 'foodSecurityParticipation', 'sharingConditions' => 'sharingConditions', 'state' => 'state', 'publishedAt' => 'publishedAt', 'archivedAt' => 'archivedAt', 'expirationDate' => 'expirationDate', 'land' => 'land', 'landName' => 'landName', 'landSurface' => 'landSurface', 'landAltitude' => 'landAltitude', 'landCity' => 'landCity', 'uuid' => 'uuid', 'createdAt' => 'createdAt', 'updatedAt' => 'updatedAt'];
    }
}