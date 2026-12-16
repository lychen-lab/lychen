<?php

namespace Lychen\TeraApiSdk\Generated\Model;

use Lychen\TeraApiSdk\Generated\Runtime\AdditionalAndPatternProperties;
use Lychen\TeraApiSdk\Generated\Runtime\AdditionalPropertiesInterface;
class LandRequestJsonld implements AdditionalPropertiesInterface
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
     * @var bool|null
     */
    public ?bool $hasTools;
    /**
     * @var string
     */
    public string $preferredInteractionMode;
    /**
     * @var bool|null
     */
    public ?bool $supportsLocalFoodSecurity;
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
        return ['context' => '@context', 'id' => '@id', 'type' => '@type', 'title' => 'title', 'message' => 'message', 'minimumSurfaceWanted' => 'minimumSurfaceWanted', 'gardeningLevel' => 'gardeningLevel', 'hasTools' => 'hasTools', 'preferredInteractionMode' => 'preferredInteractionMode', 'supportsLocalFoodSecurity' => 'supportsLocalFoodSecurity', 'sharingConditions' => 'sharingConditions', 'state' => 'state', 'publishedAt' => 'publishedAt', 'archivedAt' => 'archivedAt', 'expirationDate' => 'expirationDate', 'uuid' => 'uuid', 'createdAt' => 'createdAt', 'updatedAt' => 'updatedAt'];
    }
}