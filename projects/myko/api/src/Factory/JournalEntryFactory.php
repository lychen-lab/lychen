<?php

namespace App\Factory;

use App\Entity\JournalEntry;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

/**
 * @extends PersistentObjectFactory<JournalEntry>
 */
final class JournalEntryFactory extends PersistentObjectFactory
{
    public static function class(): string
    {
        return JournalEntry::class;
    }

    protected function defaults(): array|callable
    {
        return [
            'mushroomLog' => MushroomLogFactory::new(),
            'occurredAt' => new \DateTimeImmutable(),
            'kind' => 'note',
            'text' => self::faker()->sentence(),
        ];
    }
}
