<?php

namespace App\DataFixtures;

use App\Factory\LandFactory;
use App\Factory\LandHarvestEntryFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;
use Lychen\Fixtures\Flora\Plants;
use Symfony\Component\Uid\Uuid;

/**
 * Harvests of flora's default plants (lychen/fixtures), which flora's fixtures create with these
 * ids: tera finds their plant once flora's fixtures are loaded too.
 */
class LandHarvestEntryFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        LandHarvestEntryFactory::new(static fn (): array => [
            'land' => LandFactory::random(),
            'plantId' => Uuid::fromString(Plants::ALL[array_rand(Plants::ALL)]),
        ])->range(20, 30)->create();
    }

    public function getDependencies(): array
    {
        return [
            LandFixtures::class,
        ];
    }
}
