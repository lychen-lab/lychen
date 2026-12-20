<?php

namespace App\Story;

use App\Factory\FungusSpeciesFactory;
use Zenstruck\Foundry\Story;

/**
 * The fungus species Funga ships with, by code, as in the migration that seeds production. The
 * codes are Myko's (its own DefaultFungusSpeciesStory).
 */
final class DefaultFungusSpeciesStory extends Story
{
    public const array ALL = [
        'shiitake' => 'Lentinula edodes',
        'oyster' => 'Pleurotus ostreatus',
        'lung-oyster' => 'Pleurotus pulmonarius',
        'black-poplar' => 'Cyclocybe aegerita',
        'lions-mane' => 'Hericium erinaceus',
        'wine-cap' => 'Stropharia rugosoannulata',
        'nameko' => 'Pholiota microspora',
        'velvet-shank' => 'Flammulina velutipes',
        'reishi' => 'Ganoderma lucidum',
        'maitake' => 'Grifola frondosa',
        'jelly-ear' => 'Auricularia auricula-judae',
        'sulphur-shelf' => 'Laetiporus sulphureus',
    ];

    public function build(): void
    {
        foreach (self::ALL as $code => $scientificName) {
            FungusSpeciesFactory::createOne(['code' => $code, 'scientificName' => $scientificName]);
        }
    }
}
