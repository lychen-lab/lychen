<?php

namespace App\Factory;

use App\Entity\Inoculation;
use App\Workflow\MushroomLog\MushroomLogWorkflow;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

/**
 * @extends PersistentObjectFactory<Inoculation>
 */
final class InoculationFactory extends PersistentObjectFactory
{
    public static function class(): string
    {
        return Inoculation::class;
    }

    protected function defaults(): array|callable
    {
        return [
            // An inoculated log incubates.
            'mushroomLog' => MushroomLogFactory::new(['state' => MushroomLogWorkflow::PLACE_INCUBATING]),
            'strain' => StrainFactory::new(),
            'inoculatedAt' => new \DateTimeImmutable('today'),
            'method' => 'dowels',
            'quantity' => 30,
            'notes' => self::faker()->sentence(),
        ];
    }
}
