<?php

namespace App\Tests\Functional;

use App\Factory\FungusSpeciesFactory;
use App\Factory\PersonFactory;
use Doctrine\DBAL\Exception\UniqueConstraintViolationException;
use Lychen\Test\AbstractApiTestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use Zenstruck\Browser\Json;

class FungusSpeciesTest extends AbstractApiTestCase
{
    public function testASpeciesIsReadByItsUuid(): void
    {
        $species = FungusSpeciesFactory::createOne(['code' => 'shiitake', 'scientificName' => 'Lentinula edodes']);
        FungusSpeciesFactory::createOne(['code' => 'oyster']);
        $path = '/api/fungus_species/'.$species->getUuid();

        // The whole body: neither the int id nor the dates of the entity get out.
        $this->browser()
            ->actingAs(PersonFactory::createOne())
            ->get($path)
            ->assertStatus(200)
            ->use(static function (Json $json) use ($species, $path): void {
                self::assertEquals([
                    '@context' => '/api/contexts/FungusSpecies',
                    '@id' => $path,
                    '@type' => 'FungusSpecies',
                    'uuid' => (string) $species->getUuid(),
                    'code' => 'shiitake',
                    'scientificName' => 'Lentinula edodes',
                ], $json->decoded());
            });
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function identifiersOfNoSpecies(): iterable
    {
        yield 'a uuid no species has' => ['01936f5e-7c1a-7000-8000-000000000000'];
        yield 'no uuid' => ['not-a-uuid'];
        yield 'a code' => ['shiitake'];
    }

    #[DataProvider('identifiersOfNoSpecies')]
    public function testAnotherIdentifierIsNotFound(string $identifier): void
    {
        FungusSpeciesFactory::createOne(['code' => 'shiitake']);

        $this->browser()
            ->actingAs(PersonFactory::createOne())
            ->get('/api/fungus_species/'.$identifier)
            ->assertStatus(404);
    }

    public function testTheInternalIdIsNoIdentifier(): void
    {
        $species = FungusSpeciesFactory::createOne();

        $this->browser()
            ->actingAs(PersonFactory::createOne())
            ->get('/api/fungus_species/'.$species->getId())
            ->assertStatus(404);
    }

    public function testTheListIsEmptyWithoutSpecies(): void
    {
        $this->browser()
            ->actingAs(PersonFactory::createOne())
            ->get('/api/fungus_species')
            ->assertStatus(200)
            ->assertJsonMatches('totalItems', 0)
            ->assertJsonMatches('member', []);
    }

    public function testTheSpeciesAreListedByCode(): void
    {
        FungusSpeciesFactory::createOne(['code' => 'shiitake']);
        FungusSpeciesFactory::createOne(['code' => 'maitake']);
        FungusSpeciesFactory::createOne(['code' => 'oyster']);

        $this->browser()
            ->actingAs(PersonFactory::createOne())
            ->get('/api/fungus_species')
            ->assertStatus(200)
            ->assertJsonMatches('member[].code', ['maitake', 'oyster', 'shiitake']);
    }

    public function testThePagesFollowEachOtherWithoutGapNorRepeat(): void
    {
        foreach (['e', 'b', 'd', 'a', 'c'] as $code) {
            FungusSpeciesFactory::createOne(['code' => $code]);
        }
        $person = PersonFactory::createOne();

        foreach ([1 => ['a', 'b'], 2 => ['c', 'd'], 3 => ['e']] as $page => $codes) {
            $this->browser()
                ->actingAs($person)
                ->get('/api/fungus_species?itemsPerPage=2&page='.$page)
                ->assertStatus(200)
                ->assertJsonMatches('totalItems', 5)
                ->assertJsonMatches('member[].code', $codes);
        }
    }

    public function testTwoSpeciesCannotShareACode(): void
    {
        FungusSpeciesFactory::createOne(['code' => 'shiitake']);

        $this->expectException(UniqueConstraintViolationException::class);
        FungusSpeciesFactory::createOne(['code' => 'shiitake']);
    }
}
