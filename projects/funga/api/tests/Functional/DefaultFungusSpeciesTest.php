<?php

namespace App\Tests\Functional;

use App\Factory\PersonFactory;
use App\Story\DefaultFungusSpeciesStory;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\DependencyFactory;
use Lychen\Test\AbstractApiTestCase;
use Zenstruck\Browser\Json;

/**
 * The species Funga ships with. They are written twice, in the story (development and tests) and
 * in the migrations (production): a species added to one only fails here.
 */
class DefaultFungusSpeciesTest extends AbstractApiTestCase
{
    public function testTheStorySeedsTheListEveryoneReads(): void
    {
        DefaultFungusSpeciesStory::load();

        $this->browser()
            ->actingAs(PersonFactory::createOne())
            ->get('/api/fungus_species')
            ->assertStatus(200)
            ->assertJsonMatches('totalItems', \count(DefaultFungusSpeciesStory::ALL))
            ->use(static function (Json $json): void {
                self::assertEquals(
                    DefaultFungusSpeciesStory::ALL,
                    array_column($json->decoded()['member'], 'scientificName', 'code'),
                );
            });
    }

    public function testTheMigrationsSeedTheSameSpeciesAsTheStory(): void
    {
        $connection = self::getContainer()->get(Connection::class);
        $this->migrateAnEmptySchema($connection);

        self::assertEquals(
            DefaultFungusSpeciesStory::ALL,
            $connection->fetchAllKeyValue('SELECT code, scientific_name FROM fungus_species'),
        );
        self::assertSame(
            \count(DefaultFungusSpeciesStory::ALL),
            (int) $connection->fetchOne('SELECT COUNT(DISTINCT uuid) FROM fungus_species'),
        );
    }

    public function testACodeIsASlugAndAScientificNameABinomial(): void
    {
        foreach (DefaultFungusSpeciesStory::ALL as $code => $scientificName) {
            self::assertMatchesRegularExpression('/^[a-z]+(-[a-z]+)*$/', $code);
            self::assertMatchesRegularExpression('/^[A-Z][a-z]+ [a-z]+(-[a-z]+)*$/', $scientificName);
        }

        self::assertSame(
            array_unique(DefaultFungusSpeciesStory::ALL),
            DefaultFungusSpeciesStory::ALL,
            'Two codes name the same species.',
        );
    }

    /**
     * Runs every migration, in order, as production does. The test database comes from the mapping
     * and not from them, so they get a schema of their own, gone with the test's transaction.
     */
    private function migrateAnEmptySchema(Connection $connection): void
    {
        $connection->executeStatement('CREATE SCHEMA migrated');
        $connection->executeStatement('SET LOCAL search_path TO migrated');

        $migrations = self::getContainer()->get('doctrine.migrations.dependency_factory');
        \assert($migrations instanceof DependencyFactory);

        foreach ($migrations->getMigrationPlanCalculator()->getMigrations()->getItems() as $available) {
            $migration = $available->getMigration();
            $migration->up(new Schema());

            foreach ($migration->getSql() as $query) {
                $connection->executeStatement($query->getStatement(), $query->getParameters(), $query->getTypes());
            }
        }
    }
}
