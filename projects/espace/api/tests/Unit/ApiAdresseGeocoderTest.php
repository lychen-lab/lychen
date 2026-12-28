<?php

namespace App\Tests\Unit;

use App\Geocoding\ApiAdresseGeocoder;
use App\Geocoding\Coordinates;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;
use Symfony\Component\HttpClient\MockHttpClient;
use Symfony\Component\HttpClient\Response\MockResponse;

/**
 * What ApiAdresseGeocoder asks the API Adresse, and what it does without an answer.
 */
class ApiAdresseGeocoderTest extends TestCase
{
    private const string NOTHING = '{"type":"FeatureCollection","features":[]}';
    private const string FOUND = '{"type":"FeatureCollection","features":[{"geometry":{"type":"Point","coordinates":[1.42,50.05]}}]}';

    /** @var list<array<string, mixed>> the query of each request sent */
    private array $queries = [];

    public function testTheCityIsAskedForWithinItsPostalCode(): void
    {
        $point = $this->geocode([new MockResponse(self::FOUND)], '69100', 'Villeurbanne');

        self::assertEquals(new Coordinates(50.05, 1.42), $point);
        self::assertSame([['Villeurbanne', '69100']], $this->asked());
    }

    /** A two-letter town (Eu) is a 400, a district or an associated commune (Lomme) finds nothing. */
    public function testThePostalCodeAloneIsAskedForWhenTheCityIsNotRecognised(): void
    {
        foreach ([new MockResponse('{"code":400}', ['http_code' => 400]), new MockResponse(self::NOTHING)] as $firstAnswer) {
            $this->queries = [];
            $point = $this->geocode([$firstAnswer, new MockResponse(self::FOUND)], '76260', 'Eu');

            self::assertEquals(new Coordinates(50.05, 1.42), $point);
            self::assertSame([['Eu', '76260'], ['76260', '76260']], $this->asked());
        }
    }

    public function testNothingIsFoundForAnUnknownPostalCode(): void
    {
        self::assertNull($this->geocode([new MockResponse(self::NOTHING), new MockResponse(self::NOTHING)], '99999', 'Nulle part'));
        self::assertSame([['Nulle part', '99999'], ['99999', '99999']], $this->asked());
    }

    /** The listing's save waits for the answer: a service that is down is not asked twice. */
    public function testAServiceThatIsDownIsNotAskedAgain(): void
    {
        foreach ([new MockResponse('', ['http_code' => 503]), new MockResponse('', ['http_code' => 429]), new MockResponse('', ['error' => 'timed out'])] as $failure) {
            $this->queries = [];
            self::assertNull($this->geocode([$failure], '69001', 'Lyon'));
            self::assertSame([['Lyon', '69001']], $this->asked());
        }
    }

    /** @param list<MockResponse> $answers */
    private function geocode(array $answers, string $postalCode, ?string $city): ?Coordinates
    {
        $client = new MockHttpClient(function (string $method, string $url, array $options) use (&$answers): MockResponse {
            $this->queries[] = $options['query'];

            return array_shift($answers) ?? throw new \LogicException('One request too many.');
        }, 'https://geocoder.test/');

        return new ApiAdresseGeocoder($client, new NullLogger())->geocode($postalCode, $city);
    }

    /** @return list<array{string, string}> */
    private function asked(): array
    {
        return array_map(static fn (array $query): array => [$query['q'], $query['postcode']], $this->queries);
    }
}
