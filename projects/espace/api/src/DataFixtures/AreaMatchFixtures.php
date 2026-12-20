<?php

namespace App\DataFixtures;

use App\Story\DefaultAreaMatchesStory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class AreaMatchFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        DefaultAreaMatchesStory::load();
    }

    public function getDependencies(): array
    {
        return [
            AreaProposalFixtures::class,
            AreaRequestFixtures::class,
            PersonFixtures::class,
        ];
    }
}
