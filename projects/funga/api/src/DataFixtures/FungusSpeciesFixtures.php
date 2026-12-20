<?php

namespace App\DataFixtures;

use App\Story\DefaultFungusSpeciesStory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Bundle\FixturesBundle\FixtureGroupInterface;
use Doctrine\Persistence\ObjectManager;

class FungusSpeciesFixtures extends Fixture implements FixtureGroupInterface
{
    public function load(ObjectManager $manager): void
    {
        DefaultFungusSpeciesStory::load();
    }

    public static function getGroups(): array
    {
        return ['initial_data'];
    }
}
