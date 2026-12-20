<?php

namespace App\Geocoding;

use Psr\Log\LoggerInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Contracts\HttpClient\Exception\ExceptionInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;

/**
 * Geocodes with the French national address API (API Adresse, served by IGN's Géoplateforme):
 * the municipality of a postal code and city, never an address. `geocoder.client` holds its base
 * URL (`GEOCODER_URL`) and a short timeout: a listing is saved without coordinates rather than
 * kept waiting.
 */
final readonly class ApiAdresseGeocoder implements Geocoder
{
    public function __construct(
        #[Autowire(service: 'geocoder.client')]
        private HttpClientInterface $client,
        private LoggerInterface $logger,
    ) {
    }

    public function geocode(string $postalCode, ?string $city): ?Coordinates
    {
        try {
            $answer = $this->client->request('GET', 'search', [
                'query' => [
                    'q' => '' !== trim($city ?? '') ? trim((string) $city) : $postalCode,
                    'postcode' => $postalCode,
                    'type' => 'municipality',
                    'limit' => 1,
                ],
            ])->toArray();
        } catch (ExceptionInterface $exception) {
            $this->logger->warning('Geocoding {postalCode} failed: {message}', [
                'postalCode' => $postalCode,
                'message' => $exception->getMessage(),
            ]);

            return null;
        }

        return self::firstPoint($answer);
    }

    /**
     * The first feature's point of a GeoJSON FeatureCollection: `[longitude, latitude]`.
     *
     * @param array<mixed> $answer
     */
    private static function firstPoint(array $answer): ?Coordinates
    {
        $features = $answer['features'] ?? null;
        $feature = \is_array($features) ? ($features[0] ?? null) : null;
        $geometry = \is_array($feature) ? ($feature['geometry'] ?? null) : null;
        $point = \is_array($geometry) ? ($geometry['coordinates'] ?? null) : null;
        if (!\is_array($point) || !is_numeric($point[0] ?? null) || !is_numeric($point[1] ?? null)) {
            return null;
        }

        return new Coordinates(latitude: (float) $point[1], longitude: (float) $point[0]);
    }
}
