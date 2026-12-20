<?php

namespace App\Service\Flora;

use App\Api\Resource\Plant\Plant;
use Jane\Component\JsonSchemaRuntime\Exception\JaneExceptionInterface;
use Lychen\FloraApiSdk\Generated\Client as Flora;
use Lychen\FloraApiSdk\Generated\Exception\ApiException;
use Lychen\FloraApiSdk\Generated\Exception\NotFoundException;
use Lychen\FloraApiSdk\Generated\Runtime\Normalizer\InvalidDateException;
use Symfony\Component\Serializer\Exception\ExceptionInterface as SerializerException;
use Symfony\Contracts\HttpClient\Exception\ExceptionInterface as HttpClientException;

/**
 * The only class that talks to Flora's plants, through Flora's PHP SDK (lychen/flora-api-sdk):
 * the seam the tests replace with a mock, so that they test tera's API and never call Flora.
 *
 * Not final: PHPUnit cannot double a final class.
 */
readonly class FloraPlantClient
{
    /**
     * @param Flora $flora on the `flora.client` scoped client (services.php, framework.php)
     */
    public function __construct(private Flora $flora)
    {
    }

    /**
     * @return Plant|null null when Flora has no plant of this UUID
     *
     * @throws FloraUnavailableException
     */
    public function find(string $uuid): ?Plant
    {
        try {
            $plant = $this->flora->apiPlantsUlidGet($uuid);
        } catch (NotFoundException) {
            return null;
        } catch (ApiException|HttpClientException|SerializerException|JaneExceptionInterface|InvalidDateException|\TypeError $e) { // @phpstan-ignore catch.neverThrown, catch.neverThrown
            // Any other status, no answer, or a body that is not the plant the SDK describes. What
            // the SDK throws then (malformed JSON, a date its models cannot read, a field of another
            // type) is missing from its @throws, hence the ignore.
            throw new FloraUnavailableException(\sprintf('Flora did not give plant %s.', $uuid), previous: $e);
        }

        // A property Flora leaves out stays uninitialized in the SDK's model.
        $name = $plant->name ?? null;
        if (null === $name) {
            throw new FloraUnavailableException(\sprintf('Flora gave plant %s without a name.', $uuid));
        }

        return new Plant(
            uuid: $uuid,
            name: $name,
            melliferous: $plant->melliferous,
            medicinal: $plant->medicinal,
        );
    }
}
