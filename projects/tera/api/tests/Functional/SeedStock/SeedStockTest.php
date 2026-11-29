<?php

namespace App\Tests\Functional\SeedStock;

use App\Repository\SeedStockRepository;
use App\Tests\Utils\Abstract\AbstractApiTestCase;
use Zenstruck\Browser\Json;

class SeedStockTest extends AbstractApiTestCase
{
    public function testPut(): void
    {
        $this->markTestIncomplete('TODO');
    }

    public function testPostBelongsToTheCurrentPerson(): void
    {
        $person = $this->createPerson();

        $uuid = $this->browser()->actingAs($person)
            ->post('/api/seed_stocks', ['json' => ['name' => 'Tomatoes']])
            ->assertStatus(201)
            ->assertJsonMatches('name', 'Tomatoes')
            ->assertJsonMatches('seedStockEntries', [])
            ->use(function (Json $json) {
                // The person is never exposed
                $json->assertMissing('person');
            })
            ->json()->decoded()['uuid'];

        $seedStock = static::getContainer()->get(SeedStockRepository::class)->findOneBy(['uuid' => $uuid]);
        $this->assertSame($person->getId(), $seedStock?->getPerson()?->getId());

        $this->assertSame([$this->getIriFromResource($seedStock)], $this->listIris($person, '/api/seed_stocks'));
        $this->assertSame([], $this->listIris($this->createPerson(), '/api/seed_stocks'));
    }

    public function testPostNeedsAName(): void
    {
        $this->browser()->actingAs($this->createPerson())
            ->post('/api/seed_stocks', ['json' => []])
            ->assertStatus(422)
            ->assertJsonMatches('violations[0].propertyPath', 'name');
    }
}
