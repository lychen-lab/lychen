<?php

namespace App\Tests\Functional;

use App\Factory\FamilyFactory;
use Lychen\Test\AbstractApiTestCase;
use Symfony\Component\Clock\Test\ClockSensitiveTrait;

/**
 * The createdAt and updatedAt of lychen/model's traits, which Gedmo's TimestampableListener
 * (config/services.php) sets from Symfony's clock.
 */
class TimestampableTest extends AbstractApiTestCase
{
    use ClockSensitiveTrait;

    public function testTheCreationSetsBothDatesAndAChangeOnlyUpdatedAtWhateverTheClientSends(): void
    {
        $dates = ['createdAt' => '2020-01-01T00:00:00+00:00', 'updatedAt' => '2020-01-01T00:00:00+00:00'];

        static::mockTime(new \DateTimeImmutable('2026-06-01 10:00:00'));
        $uri = $this->browser()
            ->post('/api/seed_libraries', ['json' => ['name' => 'Avant', ...$dates]])
            ->assertStatus(201)
            ->json()->decoded()['@id'];

        $this->browser()
            ->get($uri)
            ->assertStatus(200)
            ->assertJsonMatches('createdAt', '2026-06-01T10:00:00+00:00')
            ->assertJsonMatches('updatedAt', '2026-06-01T10:00:00+00:00');

        static::mockTime(new \DateTimeImmutable('2026-06-02 11:30:00'));
        $this->browser()
            ->patch($uri, ['json' => ['name' => 'Après', ...$dates]])
            ->assertStatus(200);

        $this->browser()
            ->get($uri)
            ->assertStatus(200)
            ->assertJsonMatches('name', 'Après')
            ->assertJsonMatches('createdAt', '2026-06-01T10:00:00+00:00')
            ->assertJsonMatches('updatedAt', '2026-06-02T11:30:00+00:00');
    }

    /**
     * The entities exposed as resources type getUpdatedAt() as never null: the API leaves the
     * field out when it is, so it must have a date from the creation.
     */
    public function testAnEntityExposedAsAResourceHasItsUpdatedAtFromItsCreation(): void
    {
        static::mockTime(new \DateTimeImmutable('2026-06-01 10:00:00'));
        $family = FamilyFactory::createOne();

        $this->browser()
            ->get('/api/families/'.$family->getUlid())
            ->assertStatus(200)
            ->assertJsonMatches('createdAt', '2026-06-01T10:00:00+00:00')
            ->assertJsonMatches('updatedAt', '2026-06-01T10:00:00+00:00');
    }
}
