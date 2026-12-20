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
     * @var string|null
     */
    public ?string $postalCode;
    /**
     * @var list<string>
     */
    public array $areaTypes;
    /**
     * @var int|null
     */
    public ?int $searchRadius;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $availableFrom;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $availableUntil;
    /**
     * @var list<string>|null
     */
    public ?array $activities;
    public function definedProperties(): array
    {
        return ['title' => 'title', 'description' => 'description', 'minimalSurfaceRequested' => 'minimalSurfaceRequested', 'city' => 'city', 'postalCode' => 'postalCode', 'areaTypes' => 'areaTypes', 'searchRadius' => 'searchRadius', 'availableFrom' => 'availableFrom', 'availableUntil' => 'availableUntil', 'activities' => 'activities'];
    }
}