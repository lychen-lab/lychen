<?php

namespace App\Tests\Functional\Land;

use App\Entity\LandApiKey;
use App\Tests\Utils\Abstract\AbstractApiTestCase;
use Zenstruck\Browser\Json;

class LandApiKeyTest extends AbstractApiTestCase
{
    public function testPost(): void
    {
        $context = $this->createLandContext();

        $uuid = $this->browser()->actingAs($context->owner)
            ->post('/api/land_api_keys', ['json' => [
                'name' => 'Test API Key',
                'permissions' => ['land_member:land_task:post', 'land_member:land_task:collection'],
                'land' => $this->uuidOf($context->land),
            ]])
            ->assertSuccessful()
            ->assertJsonMatches('name', 'Test API Key')
            ->assertJsonMatches('permissions', ['land_member:land_task:post', 'land_member:land_task:collection'])
            ->assertJsonMatches('lastUsedDate', null)
            ->assertJsonMatches('expirationDate', null)
            ->use(function (Json $json) {
                $json->assertThat('uuid', fn (Json $json) => $json->isNotNull());
                $json->assertThat('token', fn (Json $json) => $json->isNotNull());
                $json->assertThat('token', fn (Json $json) => str_starts_with($json->decoded(), LandApiKey::PREFIX));
            })
            ->json()->decoded()['uuid'];

        // The key is given once: it is not stored, so no later read gives it again
        $this->browser()->actingAs($context->owner)
            ->get('/api/land_api_keys/'.$uuid)
            ->assertSuccessful()
            ->assertJsonMatches('name', 'Test API Key')
            ->assertJsonMatches('token', null);
    }
}
