<?php

namespace Lychen\EspaceApiSdk\Generated\Model;

use Lychen\EspaceApiSdk\Generated\Runtime\AdditionalAndPatternProperties;
use Lychen\EspaceApiSdk\Generated\Runtime\AdditionalPropertiesInterface;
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