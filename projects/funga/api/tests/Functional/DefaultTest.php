<?php

namespace App\Tests\Functional;

use Lychen\Test\AbstractApiTestCase;

class DefaultTest extends AbstractApiTestCase
{
    public function testDocumentationIsServed(): void
    {
        $this->browser()
            ->get('/api/docs.jsonopenapi', ['headers' => ['Accept' => 'application/vnd.openapi+json']])
            ->assertStatus(200)
            ->assertJsonMatches('info.title', 'Funga');
    }
}
