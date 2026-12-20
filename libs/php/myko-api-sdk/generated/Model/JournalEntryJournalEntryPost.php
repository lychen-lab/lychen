<?php

namespace Lychen\MykoApiSdk\Generated\Model;

use Lychen\MykoApiSdk\Generated\Runtime\AdditionalAndPatternProperties;
use Lychen\MykoApiSdk\Generated\Runtime\AdditionalPropertiesInterface;
class JournalEntryJournalEntryPost implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var string
     */
    public string $mushroomLog;
    /**
     * @var \DateTime
     */
    public \DateTime $occurredAt;
    /**
     * @var string
     */
    public string $kind;
    /**
     * @var string|null
     */
    public ?string $text;
    public function definedProperties(): array
    {
        return ['mushroomLog' => 'mushroomLog', 'occurredAt' => 'occurredAt', 'kind' => 'kind', 'text' => 'text'];
    }
}