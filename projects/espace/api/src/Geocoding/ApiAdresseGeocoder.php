<?php

namespace App\Geocoding;

use Psr\Log\LoggerInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Contracts\HttpClient\Exception\ClientExceptionInterface;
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
        $city = trim($city ?? '');

        try {
            // The service refuses a name of two letters (Eu), and knows no district nor associated
            // commune (Lomme): the postal code alone then finds a town close enough for a search.
            return ('' === $city ? null : $this->search($city, $postalCode)) ?? $this->search($postalCode, $postalCode);
        } catch (ExceptionInterface $exception) {
            $this->logger->warning('Geocoding {postalCode} failed: {message}', [
                'postalCode' => $postalCode,
                'message' => $exception->getMessage(),
            ]);

            return null;
        }
    }

    /**
     * @throws ExceptionInterface when the service does not answer: asking again would only wait longer
     */
    private function search(string $query, string $postalCode): ?Coordinates
    {
        try {
            $answer = $this->client->request('GET', 'search', [
                'query' => [
                    'q' => $query,
                    'postcode' => $postalCode,
                    'type' => 'municipality',
                    'limit' => 1,
                ],
            ])->toArray();
        } catch (ClientExceptionInterface $exception) {
            // 400: the service does not take this text. Anything else (429) is a failure.
            if (400 === $exception->getResponse()->getStatusCode()) {
                return null;
            }

            throw $exception;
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
