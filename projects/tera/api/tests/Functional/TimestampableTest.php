<?php

namespace App\Tests\Functional;

use App\Factory\SeedStockFactory;
use App\Tests\Utils\Abstract\AbstractApiTestCase;
use Symfony\Component\Clock\Test\ClockSensitiveTrait;

/**
 * The createdAt and updatedAt of lychen/model's traits, which Gedmo's TimestampableListener
 * (config/services.php) sets from Symfony's clock.
 */
class TimestampableTest extends AbstractApiTestCase
{
    use ClockSensitiveTrait;

    public function testTheCreationSetsBothDatesAndAChangeOnlyUpdatedAt(): void
    {
        $context = $this->createLandContext();

        static::mockTime(new \DateTimeImmutable('2026-06-01 10:00:00'));
        $uri = $this->browser()->actingAs($context->owner)
            ->post('/api/land_tasks', ['json' => ['title' => 'Water the tomatoes', 'land' => $this->uuidOf($context->land)]])
            ->assertStatus(201)
            ->json()->decoded()['@id'];

        $this->browser()->actingAs($context->owner)
            ->get($uri)
            ->assertSuccessful()
            ->assertJsonMatches('createdAt', '2026-06-01T10:00:00+00:00')
            ->assertJsonMatches('updatedAt', '2026-06-01T10:00:00+00:00');

        static::mockTime(new \DateTimeImmutable('2026-06-02 11:30:00'));
        $this->browser()->actingAs($context->owner)
            ->patch($uri, ['json' => ['title' => 'Mulch the tomatoes']])
            ->assertStatus(200);

        $this->browser()->actingAs($context->owner)
            ->get($uri)
            ->assertSuccessful()
            ->assertJsonMatches('createdAt', '2026-06-01T10:00:00+00:00')
            ->assertJsonMatches('updatedAt', '2026-06-02T11:30:00+00:00');
    }

    public function testADateAlreadySetIsKept(): void
    {
        $person = $this->createPerson();
        $seedStock = SeedStockFactory::createOne([
            'person' => $person,
            'createdAt' => new \DateTimeImmutable('2020-01-02 03:04:05'),
            'updatedAt' => new \DateTime('2021-02-03 04:05:06'),
        ]);

        $this->browser()->actingAs($person)
            ->get($this->getIriFromResource($seedStock))
            ->assertSuccessful()
            ->assertJsonMatches('createdAt', '2020-01-02T03:04:05+00:00')
            ->assertJsonMatches('updatedAt', '2021-02-03T04:05:06+00:00');
    }

    public function testAClientCannotChooseTheDates(): void
    {
        $person = $this->createPerson();
        $dates = ['createdAt' => '2020-01-01T00:00:00+00:00', 'updatedAt' => '2020-01-01T00:00:00+00:00'];

        static::mockTime(new \DateTimeImmutable('2026-06-01 10:00:00'));
        $uri = $this->browser()->actingAs($person)
            ->post('/api/seed_stocks', ['json' => ['name' => 'Tomatoes', ...$dates]])
            ->assertStatus(201)
            ->assertJsonMatches('createdAt', '2026-06-01T10:00:00+00:00')
            ->assertJsonMatches('updatedAt', '2026-06-01T10:00:00+00:00')
            ->json()->decoded()['@id'];

        static::mockTime(new \DateTimeImmutable('2026-06-02 11:30:00'));
        $this->browser()->actingAs($person)
            ->patch($uri, ['json' => ['name' => 'Beans', ...$dates]])
            ->assertStatus(200)
            ->assertJsonMatches('createdAt', '2026-06-01T10:00:00+00:00')
            ->assertJsonMatches('updatedAt', '2026-06-02T11:30:00+00:00');
    }
}
