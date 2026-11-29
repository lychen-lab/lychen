<?php

namespace App\Tests\Security;

use App\Factory\PersonFactory;
use Lychen\Test\AbstractApiTestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Component\Uid\Uuid;

class ReferenceDataSecurityTest extends AbstractApiTestCase
{
    /**
     * @return iterable<string, array{string}>
     */
    public static function referenceData(): iterable
    {
        yield 'fungus species' => ['/api/fungus_species'];
        yield 'wood species' => ['/api/wood_species'];
    }

    #[DataProvider('referenceData')]
    public function testAnonymousUserIsDenied(string $path): void
    {
        $this->browser()->get($path)->assertStatus(401);
        $this->browser()->get($path.'/'.Uuid::v7())->assertStatus(401);
    }

    #[DataProvider('referenceData')]
    public function testNothingIsWritableThroughTheApi(string $path): void
    {
        $item = $path.'/'.Uuid::v7();
        $person = PersonFactory::createOne();

        $this->browser()->actingAs($person)->post($path, ['json' => ['code' => 'new', 'scientificName' => 'New']])->assertStatus(405);
        $this->browser()->actingAs($person)->put($item, ['json' => ['code' => 'new', 'scientificName' => 'New']])->assertStatus(405);
        $this->browser()->actingAs($person)->patch($item, ['json' => ['code' => 'new']])->assertStatus(405);
        $this->browser()->actingAs($person)->delete($item)->assertStatus(405);
    }
}
