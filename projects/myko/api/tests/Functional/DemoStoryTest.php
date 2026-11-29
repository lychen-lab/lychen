<?php

namespace App\Tests\Functional;

use App\Entity\MushroomLog;
use App\Entity\Strain;
use App\Factory\HarvestFactory;
use App\Factory\JournalEntryFactory;
use App\Factory\MushroomLogFactory;
use App\Factory\PersonFactory;
use App\Factory\StrainFactory;
use App\Factory\ZoneFactory;
use App\Story\DefaultFungusSpeciesStory;
use App\Story\DefaultWoodSpeciesStory;
use App\Story\DemoStory;
use Lychen\Test\AbstractApiTestCase;

class DemoStoryTest extends AbstractApiTestCase
{
    public function testTheDemoFillsTheDatabase(): void
    {
        // The reference data a migration seeds in a real database.
        DefaultWoodSpeciesStory::load();
        DefaultFungusSpeciesStory::load();

        DemoStory::load();

        // Without a Zitadel, everything belongs to the fictional person.
        self::assertSame(1, PersonFactory::count());
        self::assertSame(2, ZoneFactory::count(['owner' => PersonFactory::find(['authId' => DemoStory::AUTH_ID])]));
        self::assertSame(4, StrainFactory::count());
        self::assertCount(3, array_unique(array_map(static fn (Strain $strain): string => $strain->getFungusSpecies()->getCode(), StrainFactory::all())));
        self::assertSame(40, MushroomLogFactory::count());
        self::assertGreaterThan(1, count(array_unique(array_map(static fn (MushroomLog $log): ?string => $log->getWoodSpecies()?->getCode(), MushroomLogFactory::all()))));
        self::assertGreaterThan(0, JournalEntryFactory::count(['kind' => 'soaking']));
        self::assertGreaterThan(0, JournalEntryFactory::count(['kind' => 'observation']));

        // Harvests over more than a year, none in the future, none on a log that cannot have any.
        $today = new \DateTimeImmutable('today');
        $oldest = $today;
        foreach (HarvestFactory::all() as $harvest) {
            self::assertLessThanOrEqual($today, $harvest->getHarvestedAt());
            self::assertContains($harvest->getMushroomLog()->getState(), ['fruiting', 'retired']);
            $oldest = min($oldest, $harvest->getHarvestedAt());
        }
        self::assertLessThan($today->modify('-1 year'), $oldest);
    }

    public function testTheDemoIsNotLoadedTwice(): void
    {
        $person = PersonFactory::createOne(['authId' => DemoStory::AUTH_ID]);
        ZoneFactory::createOne(['owner' => $person]);

        DemoStory::load();

        self::assertSame(1, ZoneFactory::count());
        self::assertSame(0, MushroomLogFactory::count());
        self::assertSame(1, PersonFactory::count());
    }
}
