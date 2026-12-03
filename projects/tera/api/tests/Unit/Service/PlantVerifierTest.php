<?php

namespace App\Tests\Unit\Service;

use App\Api\Resource\Plant\Plant;
use App\Service\Flora\FloraPlantClient;
use App\Service\Flora\FloraUnavailableException;
use App\Service\PlantVerifier;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * PlantVerifier on its own: no kernel, no container, no database. It is built by hand with
 * `new`, its only dependency (FloraPlantClient) being a test double made by PHPUnit.
 */
final class PlantVerifierTest extends TestCase
{
    private const string UUID = '0193a5e4-7c3b-7d2e-9f10-2b3c4d5e6f70';

    public function testAcceptsAPlantFloraKnows(): void
    {
        // A mock: checks that the verifier asks Flora for this very plant, once.
        $floraPlantClient = $this->createMock(FloraPlantClient::class);
        $floraPlantClient->expects($this->once())
            ->method('find')
            ->with(self::UUID)
            ->willReturn(new Plant(uuid: self::UUID, name: 'Tomate', melliferous: true, medicinal: false));

        new PlantVerifier($floraPlantClient)->assertPlantExists(self::UUID);
    }

    public function testRejectsAPlantFloraDoesNotKnow(): void
    {
        // A stub: only gives Flora's answer, no expectation on the call.
        $floraPlantClient = self::createStub(FloraPlantClient::class);
        $floraPlantClient->method('find')->willReturn(null);

        $this->expectException(NotFoundHttpException::class);
        $this->expectExceptionMessage('Plant '.self::UUID.' not found in Flora.');

        new PlantVerifier($floraPlantClient)->assertPlantExists(self::UUID);
    }

    public function testRejectsThePlantWhileFloraIsDown(): void
    {
        $floraPlantClient = self::createStub(FloraPlantClient::class);
        $floraPlantClient->method('find')->willThrowException(new FloraUnavailableException('Flora is down.'));

        $this->expectException(NotFoundHttpException::class);

        new PlantVerifier($floraPlantClient)->assertPlantExists(self::UUID);
    }
}
