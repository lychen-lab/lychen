<?php

namespace App\DataFixtures;

use App\Story\DefaultWoodSpeciesStory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Bundle\FixturesBundle\FixtureGroupInterface;
use Doctrine\Persistence\ObjectManager;

class WoodSpeciesFixtures extends Fixture implements FixtureGroupInterface
{
    public function load(ObjectManager $manager): void
    {
        DefaultWoodSpeciesStory::load();
    }

    public static function getGroups(): array
    {
        return ['initial_data'];
    }
}
