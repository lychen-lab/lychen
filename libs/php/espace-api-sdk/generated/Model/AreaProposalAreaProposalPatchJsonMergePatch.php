<?php

namespace Lychen\EspaceApiSdk\Generated\Model;

use Lychen\EspaceApiSdk\Generated\Runtime\AdditionalAndPatternProperties;
use Lychen\EspaceApiSdk\Generated\Runtime\AdditionalPropertiesInterface;
class AreaProposalAreaProposalPatchJsonMergePatch implements AdditionalPropertiesInterface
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
    public int $surfaceTotal;
    /**
     * @var int
     */
    public int $surfaceToShare;
    /**
     * @var string
     */
    public string $city;
    /**
     * @var int
     */
    public int $altitude;
    /**
     * @var list<string>|null
     */
    public ?array $activities;
    public function definedProperties(): array
    {
        return ['title' => 'title', 'description' => 'description', 'surfaceTotal' => 'surfaceTotal', 'surfaceToShare' => 'surfaceToShare', 'city' => 'city', 'altitude' => 'altitude', 'activities' => 'activities'];
    }
}