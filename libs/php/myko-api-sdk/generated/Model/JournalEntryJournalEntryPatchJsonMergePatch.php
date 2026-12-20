<?php

namespace Lychen\MykoApiSdk\Generated\Model;

use Lychen\MykoApiSdk\Generated\Runtime\AdditionalAndPatternProperties;
use Lychen\MykoApiSdk\Generated\Runtime\AdditionalPropertiesInterface;
class JournalEntryJournalEntryPatchJsonMergePatch implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var \DateTime
     */
    public \DateTime $occurredAt;
    /**
     * @var string|null
     */
    public ?string $text;
    /**
     * Never accepted: the kind of an entry cannot be changed (422).
     *
     * @var string|null
     */
    public ?string $kind;
    public function definedProperties(): array
    {
        return ['occurredAt' => 'occurredAt', 'text' => 'text', 'kind' => 'kind'];
    }
}