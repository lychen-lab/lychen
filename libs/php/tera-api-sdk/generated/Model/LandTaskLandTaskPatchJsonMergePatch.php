<?php

namespace Lychen\TeraApiSdk\Generated\Model;

use Lychen\TeraApiSdk\Generated\Runtime\AdditionalAndPatternProperties;
use Lychen\TeraApiSdk\Generated\Runtime\AdditionalPropertiesInterface;
class LandTaskLandTaskPatchJsonMergePatch implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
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
        return ['title' => 'title', 'content' => 'content', 'startDate' => 'startDate', 'dueDate' => 'dueDate', 'landArea' => 'landArea'];
    }
}