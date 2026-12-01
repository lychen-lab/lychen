<?php

namespace App\Service;

use App\Service\Flora\FloraPlantClient;
use App\Service\Flora\FloraUnavailableException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

readonly class PlantVerifier
{
    public function __construct(private FloraPlantClient $floraPlantClient)
    {
    }

    public function assertPlantExists(string $plantUuid): void
    {
        try {
            $plant = $this->floraPlantClient->find($plantUuid);
        } catch (FloraUnavailableException) {
            // Whatever the reason Flora gives no plant, it is not one tera can link.
            $plant = null;
        }

        if (null === $plant) {
            throw new NotFoundHttpException("Plant {$plantUuid} not found in Flora.");
        }
    }
}
