<?php

namespace Lychen\EspaceApiSdk\Generated\Model;

use Lychen\EspaceApiSdk\Generated\Runtime\AdditionalAndPatternProperties;
use Lychen\EspaceApiSdk\Generated\Runtime\AdditionalPropertiesInterface;
class AreaRequestAreaRequestPatchJsonMergePatch implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var string
     */
    public string $title;
    /**
     * @var string
     */
    public string $description;
    /**
     * @var int
     */
    public int $minimalSurfaceRequested;
    /**
     * @var string
     */
    public string $city;
    /**
     * @var list<string>|null
     */
    public ?array $activities;
    public function definedProperties(): array
    {
        return ['title' => 'title', 'description' => 'description', 'minimalSurfaceRequested' => 'minimalSurfaceRequested', 'city' => 'city', 'activities' => 'activities'];
    }
}