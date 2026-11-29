<?php

namespace App\Tests\Functional;

use App\Entity\Strain;
use App\Factory\HarvestFactory;
use App\Factory\InoculationFactory;
use App\Factory\JournalEntryFactory;
use App\Factory\MushroomLogFactory;
use App\Factory\PersonFactory;
use App\Factory\StrainFactory;
use App\Factory\ZoneFactory;
use App\Story\DefaultFungusSpeciesStory;
use App\Story\DefaultWoodSpeciesStory;
use App\Story\DemoStory;
use Lychen\Test\AbstractApiTestCase;
use PHPUnit\Framework\Attributes\TestWith;

class DemoStoryTest extends AbstractApiTestCase
{
    // On an empty database, and on one where a migration already seeded the reference data.
    #[TestWith([false])]
    #[TestWith([true])]
    public function testTheDemoFillsTheDatabase(bool $referenceDataSeeded): void
    {
        if ($referenceDataSeeded) {
            DefaultWoodSpeciesStory::load();
            DefaultFungusSpeciesStory::load();
        }

        DemoStory::load();

        self::assertSame(2, ZoneFactory::count());
        self::assertSame(4, StrainFactory::count());
        self::assertSame(
            3,
            count(array_unique(array_map(static fn (Strain $strain): string => $strain->getFungusSpecies()->getCode(), StrainFactory::all()))),
        );
        self::assertSame(40, MushroomLogFactory::count());
        self::assertSame(6, MushroomLogFactory::count(['state' => 'prepared']));
        self::assertSame(4, MushroomLogFactory::count(['state' => 'incubating']));
        self::assertSame(28, MushroomLogFactory::count(['state' => 'fruiting']));
        self::assertSame(2, MushroomLogFactory::count(['state' => 'retired']));
        self::assertSame(34, InoculationFactory::count());
        self::assertGreaterThan(0, JournalEntryFactory::count(['kind' => 'soaking']));
        self::assertGreaterThan(0, JournalEntryFactory::count(['kind' => 'observation']));

        // Two seasons of harvests, none in the future.
        $years = [];
        foreach (HarvestFactory::all() as $harvest) {
            self::assertLessThanOrEqual(new \DateTimeImmutable('today'), $harvest->getHarvestedAt());
            $years[$harvest->getHarvestedAt()->format('Y')] = true;
        }
        self::assertGreaterThanOrEqual(2, count($years));
    }

    public function testLoadingAgainOnAFilledDatabaseChangesNothing(): void
    {
        PersonFactory::createOne(['authId' => DemoStory::AUTH_ID]);

        DemoStory::load();

        self::assertSame(0, ZoneFactory::count());
        self::assertSame(0, MushroomLogFactory::count());
    }
}
