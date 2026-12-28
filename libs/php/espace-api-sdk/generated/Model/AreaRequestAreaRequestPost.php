<?php

namespace Lychen\EspaceApiSdk\Generated\Model;

use Lychen\EspaceApiSdk\Generated\Runtime\AdditionalAndPatternProperties;
use Lychen\EspaceApiSdk\Generated\Runtime\AdditionalPropertiesInterface;
class AreaRequestAreaRequestPost implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var string
     */
    public string $uuid;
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
     * The kinds of space the requester would take: none, any kind.
     *
     * @var list<string>
     */
    public array $areaTypes;
    /**
     * How far from the postal code the requester would go, in km.
     *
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
     * @var list<string>
     */
    public array $activities;
    public function definedProperties(): array
    {
        return ['uuid' => 'uuid', 'title' => 'title', 'description' => 'description', 'minimalSurfaceRequested' => 'minimalSurfaceRequested', 'city' => 'city', 'postalCode' => 'postalCode', 'areaTypes' => 'areaTypes', 'searchRadius' => 'searchRadius', 'availableFrom' => 'availableFrom', 'availableUntil' => 'availableUntil', 'activities' => 'activities'];
    }
}