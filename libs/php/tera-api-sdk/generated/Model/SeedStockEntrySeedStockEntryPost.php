<?php

namespace Lychen\TeraApiSdk\Generated\Model;

use Lychen\TeraApiSdk\Generated\Runtime\AdditionalAndPatternProperties;
use Lychen\TeraApiSdk\Generated\Runtime\AdditionalPropertiesInterface;
class SeedStockEntrySeedStockEntryPost implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var string
     */
    public string $seedStock;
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
     * @var bool
     */
    public bool $publiclyShared = false;
    public function definedProperties(): array
    {
        return ['seedStock' => 'seedStock', 'variety' => 'variety', 'quantityInGram' => 'quantityInGram', 'quantityInNumberOfSeed' => 'quantityInNumberOfSeed', 'purchaseDate' => 'purchaseDate', 'publiclyShared' => 'publiclyShared'];
    }
}