<?php

namespace App\Tests\Functional;

use App\Factory\PersonFactory;
use Lychen\Test\AbstractApiTestCase;
use Symfony\Component\Clock\Test\ClockSensitiveTrait;

/**
 * The createdAt of lychen/model's trait, which Gedmo's TimestampableListener
 * (config/services.php) sets from Symfony's clock. No entity has an updatedAt here.
 */
class TimestampableTest extends AbstractApiTestCase
{
    use ClockSensitiveTrait;

    public function testOnlyTheCreationSetsCreatedAtWhateverTheClientSends(): void
    {
        $proposer = PersonFactory::createOne();
        $date = ['createdAt' => '2020-01-01T00:00:00+00:00'];

        static::mockTime(new \DateTimeImmutable('2026-06-01 10:00:00'));
        $uri = $this->browser()
            ->actingAs($proposer)
            ->post('/api/area_proposals', ['json' => [
                'title' => 'Jardin partagé',
                'description' => 'Un grand jardin ensoleillé',
                'surfaceTotal' => 200,
                'surfaceToShare' => 50,
                'city' => 'Lyon',
                'altitude' => 170,
                ...$date,
            ]])
            ->assertStatus(201)
            ->assertJsonMatches('createdAt', '2026-06-01T10:00:00+00:00')
            ->json()->decoded()['@id'];

        static::mockTime(new \DateTimeImmutable('2026-06-02 11:30:00'));
        $this->browser()
            ->actingAs($proposer)
            ->patch($uri, ['json' => ['title' => 'Verger partagé', ...$date]])
            ->assertStatus(200)
            ->assertJsonMatches('title', 'Verger partagé');

        $this->browser()
            ->actingAs($proposer)
            ->get($uri)
            ->assertStatus(200)
            ->assertJsonMatches('createdAt', '2026-06-01T10:00:00+00:00');
    }
}
