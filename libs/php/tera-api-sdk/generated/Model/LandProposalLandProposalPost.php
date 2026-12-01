<?php

namespace Lychen\TeraApiSdk\Generated\Model;

use Lychen\TeraApiSdk\Generated\Runtime\AdditionalAndPatternProperties;
use Lychen\TeraApiSdk\Generated\Runtime\AdditionalPropertiesInterface;
class LandProposalLandProposalPost implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var string
     */
    public string $land;
    /**
     * @var string
     */
    public string $title;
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
     * @var bool
     */
    public bool $hasParking = false;
    /**
     * @var bool
     */
    public bool $hasTools = false;
    /**
     * @var bool
     */
    public bool $hasShed = false;
    /**
     * @var bool
     */
    public bool $hasWaterPoint = false;
    /**
     * @var bool
     */
    public bool $hasIndependentAccess = false;
    /**
     * @var string
     */
    public string $gardenState;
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
     * @var int
     */
    public int $gardenTotalSurface;
    /**
     * @var bool
     */
    public bool $foodSecurityParticipation = false;
    /**
     * @var list<string>
     */
    public array $sharingConditions;
    public function definedProperties(): array
    {
        return ['land' => 'land', 'title' => 'title', 'description' => 'description', 'soilType' => 'soilType', 'orientation' => 'orientation', 'hasParking' => 'hasParking', 'hasTools' => 'hasTools', 'hasShed' => 'hasShed', 'hasWaterPoint' => 'hasWaterPoint', 'hasIndependentAccess' => 'hasIndependentAccess', 'gardenState' => 'gardenState', 'preferredInteractionMode' => 'preferredInteractionMode', 'gardeningLevel' => 'gardeningLevel', 'lookingForGardenerLevel' => 'lookingForGardenerLevel', 'gardenTotalSurface' => 'gardenTotalSurface', 'foodSecurityParticipation' => 'foodSecurityParticipation', 'sharingConditions' => 'sharingConditions'];
    }
}