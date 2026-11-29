<?php

namespace App\Story;

use App\Factory\WoodSpeciesFactory;
use Zenstruck\Foundry\Story;

/**
 * The wood species Myko ships with, by code, as in libs/typescript/myko/constants/WoodSpecies.ts
 * (the app translates the code).
 */
final class DefaultWoodSpeciesStory extends Story
{
    public const array ALL = [
        'oak' => 'Quercus',
        'beech' => 'Fagus',
        'hornbeam' => 'Carpinus',
        'chestnut' => 'Castanea',
        'birch' => 'Betula',
        'poplar' => 'Populus',
        'maple' => 'Acer',
        'alder' => 'Alnus',
        'hazel' => 'Corylus',
        'ash' => 'Fraxinus',
        'willow' => 'Salix',
        'wild-cherry' => 'Prunus avium',
    ];

    public function build(): void
    {
        foreach (self::ALL as $code => $scientificName) {
            $this->addState($code, WoodSpeciesFactory::new(['code' => $code, 'scientificName' => $scientificName])->create());
        }
    }
}
