<?php

namespace App\Factory;

use App\Entity\MushroomLog;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

/**
 * @extends PersistentObjectFactory<MushroomLog>
 */
final class MushroomLogFactory extends PersistentObjectFactory
{
    public static function class(): string
    {
        return MushroomLog::class;
    }

    protected function defaults(): array|callable
    {
        return [
            'zone' => ZoneFactory::new(),
            'label' => self::faker()->unique()->bothify('B-####'),
            'notes' => self::faker()->sentence(),
        ];
    }
}
