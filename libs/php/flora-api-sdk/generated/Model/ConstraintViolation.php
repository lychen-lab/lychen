<?php

namespace Lychen\FloraApiSdk\Generated\Model;

use Lychen\FloraApiSdk\Generated\Runtime\AdditionalAndPatternProperties;
use Lychen\FloraApiSdk\Generated\Runtime\AdditionalPropertiesInterface;
class ConstraintViolation implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var int
     */
    public int $status = 422;
    /**
     * @var list<ConstraintViolationViolationsItem>
     */
    public array $violations;
    /**
     * @var string
     */
    public string $detail;
    /**
     * @var string
     */
    public string $type;
    /**
     * @var string|null
     */
    public ?string $title;
    /**
     * @var string|null
     */
    public ?string $instance;
    public function definedProperties(): array
    {
        return ['status' => 'status', 'violations' => 'violations', 'detail' => 'detail', 'type' => 'type', 'title' => 'title', 'instance' => 'instance'];
    }
}