<?php

namespace Lychen\FloraApiSdk\Generated\Model;

use Lychen\FloraApiSdk\Generated\Runtime\AdditionalAndPatternProperties;
use Lychen\FloraApiSdk\Generated\Runtime\AdditionalPropertiesInterface;
class Error implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * A short, human-readable summary of the problem.
     *
     * @var string|null
     */
    public ?string $title;
    /**
     * A human-readable explanation specific to this occurrence of the problem.
     *
     * @var string|null
     */
    public ?string $detail;
    /**
     * @var int|null
     */
    public ?int $status = 400;
    /**
     * A URI reference that identifies the specific occurrence of the problem. It may or may not yield further information if dereferenced.
     *
     * @var string|null
     */
    public ?string $instance;
    /**
     * A URI reference that identifies the problem type
     *
     * @var string
     */
    public string $type;
    public function definedProperties(): array
    {
        return ['title' => 'title', 'detail' => 'detail', 'status' => 'status', 'instance' => 'instance', 'type' => 'type'];
    }
}