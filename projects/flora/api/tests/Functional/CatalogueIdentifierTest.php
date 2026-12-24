<?php

namespace App\Tests\Functional;

use App\Factory\ConsumptionMethodFactory;
use App\Factory\CultivationFactory;
use App\Factory\ExposureFactory;
use App\Factory\FamilyFactory;
use App\Factory\LunarTypeFactory;
use App\Factory\MaturityFactory;
use App\Factory\PartFactory;
use App\Factory\PlantFactory;
use App\Factory\PlantPartFactory;
use App\Factory\SoilTypeFactory;
use App\Factory\SpeciesFactory;
use Lychen\Test\AbstractApiTestCase;
use Lychen\UtilModel\Abstract\AbstractIdOrmAndUuidApiIdentified;
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Component\Uid\Uuid;
use Symfony\Component\Uid\UuidV7;
use Zenstruck\Browser\Json;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

/**
 * The catalogue's entities are API resources themselves: their uuid is the only identifier the
 * API gives, never the database's id.
 */
class CatalogueIdentifierTest extends AbstractApiTestCase
{
    /**
     * @param class-string<PersistentObjectFactory<AbstractIdOrmAndUuidApiIdentified>> $factory
     */
    #[DataProvider('resources')]
    public function testTheUuidIsTheOnlyIdentifier(string $path, string $factory): void
    {
        $uuid = $factory::createOne()->getUuid();
        self::assertInstanceOf(UuidV7::class, $uuid);
        $iri = $path.'/'.$uuid->toRfc4122();

        $this->browser()
            ->get($iri)
            ->assertStatus(200)
            ->assertJsonMatches('"@id"', $iri)
            ->assertJsonMatches('uuid', $uuid->toRfc4122())
            ->use(static function (Json $json): void {
                $json->assertMissing('id')->assertMissing('ulid');
            });

        $this->browser()
            ->get($path)
            ->assertStatus(200)
            ->assertJsonMatches("length(member[?uuid=='".$uuid->toRfc4122()."'])", 1)
            ->use(static function (Json $json): void {
                $json->assertMissing('member[0].id')->assertMissing('member[0].ulid');
            });
    }

    /**
     * @return iterable<string, array{string, class-string}>
     */
    public static function resources(): iterable
    {
        yield 'ConsumptionMethod' => ['/api/consumption_methods', ConsumptionMethodFactory::class];
        yield 'Cultivation' => ['/api/cultivations', CultivationFactory::class];
        yield 'Exposure' => ['/api/exposures', ExposureFactory::class];
        yield 'Family' => ['/api/families', FamilyFactory::class];
        yield 'LunarType' => ['/api/lunar_types', LunarTypeFactory::class];
        yield 'Maturity' => ['/api/maturities', MaturityFactory::class];
        yield 'Part' => ['/api/parts', PartFactory::class];
        yield 'Plant' => ['/api/plants', PlantFactory::class];
        yield 'PlantPart' => ['/api/plant_parts', PlantPartFactory::class];
        yield 'SoilType' => ['/api/soil_types', SoilTypeFactory::class];
        yield 'Species' => ['/api/species', SpeciesFactory::class];
    }

    public function testTheDatabaseIdIsNotAnIdentifier(): void
    {
        $family = FamilyFactory::createOne();

        $this->browser()
            ->get('/api/families/'.$family->getId())
            ->assertStatus(404);
    }

    public function testARowCreatedWithAUlidKeepsItsValue(): void
    {
        // Its version and variant digits are anything (here `c` and `7`), which a uuid v7 never has.
        $legacy = Uuid::fromString('0193a7b2-1c4d-c9e8-7f6a-5b4c3d2e1f00');
        FamilyFactory::createOne(['uuid' => $legacy]);

        $this->browser()
            ->get('/api/families/'.$legacy->toRfc4122())
            ->assertStatus(200)
            ->assertJsonMatches('uuid', $legacy->toRfc4122());
    }
}
