<?php

namespace App\Factory;

use App\Entity\FungusSpecies;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

/**
 * @extends PersistentObjectFactory<FungusSpecies>
 */
final class FungusSpeciesFactory extends PersistentObjectFactory
{
    public static function class(): string
    {
        return FungusSpecies::class;
    }

    protected function defaults(): array|callable
    {
        return [
            'code' => self::faker()->regexify('[a-z]{16}'),
            'scientificName' => self::faker()->words(2, true),
        ];
    }
}
