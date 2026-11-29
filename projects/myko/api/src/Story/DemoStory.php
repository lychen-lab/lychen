<?php

namespace App\Story;

use App\Entity\MushroomLog;
use App\Entity\Person;
use App\Factory\FungusSpeciesFactory;
use App\Factory\HarvestFactory;
use App\Factory\InoculationFactory;
use App\Factory\JournalEntryFactory;
use App\Factory\MushroomLogFactory;
use App\Factory\PersonFactory;
use App\Factory\StrainFactory;
use App\Factory\WoodSpeciesFactory;
use App\Factory\ZoneFactory;
use App\Workflow\MushroomLog\MushroomLogWorkflow;
use Lychen\UtilZitadelBundle\Fixtures\TestAccounts;
use Zenstruck\Foundry\Attribute\AsFixture;
use Zenstruck\Foundry\Story;

use function Zenstruck\Foundry\Persistence\flush_after;

/**
 * Demo data for local development and screenshots, never for production: two zones, four strains,
 * forty logs (some prepared, some incubating, some fruiting, two retired), their journal and
 * their harvests over the last two seasons, the last one today. Everything is relative to today
 * and there is no randomness, so two loads give the same screens.
 *
 * It belongs to the shared test account person-1 (lychen/zitadel TestAccounts) when there is a
 * Zitadel, so that you can sign in and see it, and to a fictional person `demo` otherwise.
 *
 * Loaded by name, never with the Doctrine fixtures. The reference data (species) must be there,
 * as in any migrated database:
 *
 *     bin/console foundry:load-fixtures demo --append
 *
 * Loading again changes nothing.
 */
#[AsFixture(name: 'demo')]
final class DemoStory extends Story
{
    public const string AUTH_ID = 'demo';

    // Strains: fungus species code, name, supplier.
    private const array STRAINS = [
        ['shiitake', 'M3782', 'Mycélium du Jura'],
        ['shiitake', 'Cs-11', 'Mycélium du Jura'],
        ['oyster', 'P80', 'La Cave aux Champignons'],
        ['lions-mane', 'H4', 'La Cave aux Champignons'],
    ];

    private const array WOODS = ['oak', 'beech', 'hornbeam', 'chestnut', 'birch', 'poplar', 'maple'];

    public function __construct(private readonly TestAccounts $testAccounts)
    {
    }

    public function build(): void
    {
        $account = $this->testAccounts->isConfigured() ? $this->testAccounts->ensure(TestAccounts::PERSON_1) : null;
        $authId = $account?->userId ?? self::AUTH_ID;
        $person = PersonFactory::findBy(['authId' => $authId])[0]
            ?? PersonFactory::createOne(['authId' => $authId, 'email' => $account?->email ?? 'demo@myko.test']);

        if (ZoneFactory::count(['owner' => $person]) > 0) {
            return;
        }

        // Written all at once, at the end: a load that fails half way writes nothing, and the next
        // one starts over instead of finding empty zones.
        flush_after(fn () => $this->fill($person));
    }

    private function fill(Person $person): void
    {
        $zones = [
            ZoneFactory::createOne(['owner' => $person, 'name' => 'Sous-bois', 'description' => 'Au nord du jardin, à l’ombre des chênes.']),
            ZoneFactory::createOne(['owner' => $person, 'name' => 'Cave', 'description' => 'Fraîche et humide, pour la production d’automne.']),
        ];
        $strains = array_map(static fn (array $strain) => StrainFactory::createOne([
            'owner' => $person,
            'fungusSpecies' => FungusSpeciesFactory::find(['code' => $strain[0]]),
            'name' => $strain[1],
            'supplier' => $strain[2],
            'notes' => null,
        ]), self::STRAINS);

        $today = new \DateTimeImmutable('today');
        for ($i = 1; $i <= 40; ++$i) {
            // 1-20 inoculated long ago (the last two retired), 21-34 this season (21-30 are
            // already fruiting), 35-40 still to inoculate.
            $inoculatedAt = match (true) {
                $i <= 20 => $today->modify('-20 months'),
                $i <= 34 => $today->modify('-8 months'),
                default => null,
            };
            $state = match (true) {
                null === $inoculatedAt => MushroomLogWorkflow::PLACE_PREPARED,
                $i >= 19 && $i <= 20 => MushroomLogWorkflow::PLACE_RETIRED,
                $i <= 30 => MushroomLogWorkflow::PLACE_FRUITING,
                default => MushroomLogWorkflow::PLACE_INCUBATING,
            };
            $log = MushroomLogFactory::createOne([
                'zone' => $zones[$i <= 24 ? 0 : 1],
                'label' => sprintf('B-%03d', $i),
                'woodSpecies' => WoodSpeciesFactory::find(['code' => self::WOODS[$i % count(self::WOODS)]]),
                'cutAt' => ($inoculatedAt ?? $today)->modify('-1 month'),
                'diameterCm' => 10 + $i % 5,
                'lengthCm' => 80 + 10 * ($i % 3),
                'notes' => null,
                'state' => $state,
            ]);

            if (null === $inoculatedAt) {
                continue;
            }
            InoculationFactory::createOne([
                'mushroomLog' => $log,
                'strain' => $strains[$i % count($strains)],
                'inoculatedAt' => $inoculatedAt,
                'quantity' => 30 + 5 * ($i % 3),
                'notes' => null,
            ]);
            $this->journal($log, $inoculatedAt, 'state_change', 'prepared → incubating');
            if (0 === $i % 3) {
                $this->journal($log, $inoculatedAt->modify('+3 months'), 'observation', 'Le mycélium sort aux extrémités.');
            }

            // Harvests: from none to four, the oldest logs having had the most.
            $harvestedAt = match (true) {
                $i <= 18 => array_slice(['-16 months', '-12 months', '-4 months', '-1 month'], $i % 3),
                $i <= 20 => ['-16 months', '-12 months'],
                $i <= 30 => ['-1 month', 'today'],
                default => [],
            };
            foreach ($harvestedAt as $n => $when) {
                $day = $today->modify($when);
                if (0 === $n) {
                    $this->journal($log, $day, 'state_change', 'incubating → fruiting');
                }
                $this->journal($log, $day->modify('-2 days'), 'soaking', null);
                HarvestFactory::createOne([
                    'mushroomLog' => $log,
                    'harvestedAt' => $day,
                    'weightGrams' => 150 + ($i * 53 + $n * 71) % 450,
                    'notes' => null,
                ]);
            }
            if (MushroomLogWorkflow::PLACE_RETIRED === $state) {
                $this->journal($log, $today->modify('-6 months'), 'state_change', 'fruiting → retired');
            }
        }
    }

    private function journal(MushroomLog $log, \DateTimeImmutable $at, string $kind, ?string $text): void
    {
        JournalEntryFactory::createOne(['mushroomLog' => $log, 'occurredAt' => $at, 'kind' => $kind, 'text' => $text]);
    }
}
