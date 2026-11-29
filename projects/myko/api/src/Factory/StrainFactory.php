<?php

namespace App\Factory;

use App\Entity\Strain;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

/**
 * @extends PersistentObjectFactory<Strain>
 */
final class StrainFactory extends PersistentObjectFactory
{
    public static function class(): string
    {
        return Strain::class;
    }

    protected function defaults(): array|callable
    {
        return [
            'fungusSpecies' => FungusSpeciesFactory::new(),
            'name' => self::faker()->bothify('M####'),
            'supplier' => self::faker()->company(),
            'notes' => self::faker()->sentence(),
            'owner' => PersonFactory::new(),
        ];
    }
}
