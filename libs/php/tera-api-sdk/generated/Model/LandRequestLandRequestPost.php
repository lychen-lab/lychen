<?php

namespace Lychen\TeraApiSdk\Generated\Model;

use Lychen\TeraApiSdk\Generated\Runtime\AdditionalAndPatternProperties;
use Lychen\TeraApiSdk\Generated\Runtime\AdditionalPropertiesInterface;
class LandRequestLandRequestPost implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var string
     */
    public string $title;
    /**
     * @var iterable<string, mixed>
     */
    public iterable $message;
    /**
     * @var int|null
     */
    public ?int $minimumSurfaceWanted;
    /**
     * @var string
     */
    public string $gardeningLevel;
    /**
     * @var bool
     */
    public bool $hasTools = false;
    /**
     * @var string
     */
    public string $preferredInteractionMode;
    /**
     * @var bool
     */
    public bool $supportsLocalFoodSecurity = false;
    /**
     * @var list<string>
     */
    public array $sharingConditions;
    public function definedProperties(): array
    {
        return ['title' => 'title', 'message' => 'message', 'minimumSurfaceWanted' => 'minimumSurfaceWanted', 'gardeningLevel' => 'gardeningLevel', 'hasTools' => 'hasTools', 'preferredInteractionMode' => 'preferredInteractionMode', 'supportsLocalFoodSecurity' => 'supportsLocalFoodSecurity', 'sharingConditions' => 'sharingConditions'];
    }
}