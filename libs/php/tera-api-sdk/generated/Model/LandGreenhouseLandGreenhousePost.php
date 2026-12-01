<?php

namespace Lychen\TeraApiSdk\Generated\Model;

use Lychen\TeraApiSdk\Generated\Runtime\AdditionalAndPatternProperties;
use Lychen\TeraApiSdk\Generated\Runtime\AdditionalPropertiesInterface;
class LandGreenhouseLandGreenhousePost implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var string
     */
    public string $land;
    /**
     * @var string
     */
    public string $name;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $constructionDate;
    public function definedProperties(): array
    {
        return ['land' => 'land', 'name' => 'name', 'constructionDate' => 'constructionDate'];
    }
}