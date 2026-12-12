<?php

namespace App\Tests\Functional;

use App\Entity\SeedLibrary;
use Lychen\Api\UuidContract;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\Uuid;

/**
 * lychen/api's uuid contract is lychen/model's UuidIdentifiedInterface, which flora's
 * entities implement through AbstractIdOrmAndUuidApiIdentified.
 */
class UuidContractTest extends TestCase
{
    public function testAnEntityBuiltOnLychenModelFulfillsIt(): void
    {
        self::assertTrue(UuidContract::isFulfilledBy(SeedLibrary::class));

        $library = new SeedLibrary();
        self::assertSame($library->getUuid(), UuidContract::uuidOf($library));
    }

    public function testAUuidGetterWithoutTheInterfaceDoesNot(): void
    {
        $entity = new class(Uuid::v7()) {
            public function __construct(private readonly Uuid $uuid)
            {
            }

            public function getUuid(): Uuid
            {
                return $this->uuid;
            }
        };

        self::assertFalse(UuidContract::isFulfilledBy($entity::class));

        $this->expectException(\LogicException::class);
        UuidContract::uuidOf($entity);
    }

    public function testAClassWithoutUuidDoesNot(): void
    {
        self::assertFalse(UuidContract::isFulfilledBy(\stdClass::class));

        $this->expectException(\LogicException::class);
        UuidContract::uuidOf(new \stdClass());
    }
}
