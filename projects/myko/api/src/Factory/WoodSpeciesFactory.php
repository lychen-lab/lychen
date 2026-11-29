<?php

namespace App\Factory;

use App\Entity\WoodSpecies;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

/**
 * @extends PersistentObjectFactory<WoodSpecies>
 */
final class WoodSpeciesFactory extends PersistentObjectFactory
{
    public static function class(): string
    {
        return WoodSpecies::class;
    }

    protected function defaults(): array|callable
    {
        return [
            'code' => self::faker()->regexify('[a-z]{16}'),
            'scientificName' => self::faker()->words(2, true),
        ];
    }
}
