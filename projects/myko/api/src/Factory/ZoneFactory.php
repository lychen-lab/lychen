<?php

namespace App\Factory;

use App\Entity\Zone;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

/**
 * @extends PersistentObjectFactory<Zone>
 */
final class ZoneFactory extends PersistentObjectFactory
{
    public static function class(): string
    {
        return Zone::class;
    }

    protected function defaults(): array|callable
    {
        return [
            'name' => self::faker()->words(2, true),
            'description' => self::faker()->sentence(),
            'owner' => PersonFactory::new(),
        ];
    }
}
