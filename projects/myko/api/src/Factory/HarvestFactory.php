<?php

namespace App\Factory;

use App\Entity\Harvest;
use App\Workflow\MushroomLog\MushroomLogWorkflow;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

/**
 * @extends PersistentObjectFactory<Harvest>
 */
final class HarvestFactory extends PersistentObjectFactory
{
    public static function class(): string
    {
        return Harvest::class;
    }

    protected function defaults(): array|callable
    {
        return [
            // A harvested log fruits.
            'mushroomLog' => MushroomLogFactory::new(['state' => MushroomLogWorkflow::PLACE_FRUITING]),
            'harvestedAt' => new \DateTimeImmutable('today'),
            'weightGrams' => self::faker()->numberBetween(50, 800),
            'notes' => self::faker()->sentence(),
        ];
    }
}
