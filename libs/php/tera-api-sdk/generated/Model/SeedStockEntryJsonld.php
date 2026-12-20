<?php

namespace Lychen\TeraApiSdk\Generated\Model;

use Lychen\TeraApiSdk\Generated\Runtime\AdditionalAndPatternProperties;
use Lychen\TeraApiSdk\Generated\Runtime\AdditionalPropertiesInterface;
class SeedStockEntryJsonld implements AdditionalPropertiesInterface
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
    public ?string $seedStock;
    /**
     * @var string|null
     */
    public ?string $variety;
    /**
     * @var int|null
     */
    public ?int $quantityInGram;
    /**
     * @var int|null
     */
    public ?int $quantityInNumberOfSeed;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $purchaseDate;
    /**
     * @var bool|null
     */
    public ?bool $publiclyShared;
    /**
     * The uuid of the Flora seed lot the seeds came from, when a seed library gave them.
     *
     * @var string|null
     */
    public ?string $receivedFromSeedLot;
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
        return ['context' => '@context', 'id' => '@id', 'type' => '@type', 'seedStock' => 'seedStock', 'variety' => 'variety', 'quantityInGram' => 'quantityInGram', 'quantityInNumberOfSeed' => 'quantityInNumberOfSeed', 'purchaseDate' => 'purchaseDate', 'publiclyShared' => 'publiclyShared', 'receivedFromSeedLot' => 'receivedFromSeedLot', 'uuid' => 'uuid', 'createdAt' => 'createdAt', 'updatedAt' => 'updatedAt'];
    }
}