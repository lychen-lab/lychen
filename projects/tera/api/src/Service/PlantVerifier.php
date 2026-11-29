<?php

namespace App\Service;

use Symfony\Component\DependencyInjection\Attribute\Target;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Contracts\HttpClient\HttpClientInterface;

readonly class PlantVerifier
{
    public function __construct(#[Target('flora.client')] private HttpClientInterface $floraClient)
    {
    }

    public function assertPlantExists(string $plantUuid): void
    {
        try {
            $this->floraClient->request(
                'GET',
                "/api/plants/{$plantUuid}",
            );
        } catch (\Exception $e) {
            throw new NotFoundHttpException("Plant {$plantUuid} not found in Flora.");
        }
    }
}
