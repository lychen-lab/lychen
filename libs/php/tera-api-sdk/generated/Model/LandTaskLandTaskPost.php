<?php

namespace Lychen\TeraApiSdk\Generated\Model;

use Lychen\TeraApiSdk\Generated\Runtime\AdditionalAndPatternProperties;
use Lychen\TeraApiSdk\Generated\Runtime\AdditionalPropertiesInterface;
class LandTaskLandTaskPost implements AdditionalPropertiesInterface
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
    public iterable $content;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $startDate;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $dueDate;
    /**
     * @var string|null
     */
    public ?string $landArea;
    public function definedProperties(): array
    {
        return ['land' => 'land', 'title' => 'title', 'content' => 'content', 'startDate' => 'startDate', 'dueDate' => 'dueDate', 'landArea' => 'landArea'];
    }
}