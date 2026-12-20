<?php

namespace App\Api\Transform;

use App\Entity\GeolocatedInterface;
use App\Geocoding\Coordinates;
use App\Geocoding\PublicLocation;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\ObjectMapper\TransformCallableInterface;

/**
 * Object mapper transform giving a listing's distance in km from the point the query searches
 * around (`?near=lat,lng`), from its public position as NearFilter measures it. Null without a
 * point to measure from, or coordinates.
 *
 * @implements TransformCallableInterface<object, object>
 */
final readonly class DistanceFromSearchPoint implements TransformCallableInterface
{
    public function __construct(private RequestStack $requestStack)
    {
    }

    public function __invoke(mixed $value, object $source, ?object $target): mixed
    {
        $point = Coordinates::fromString($this->requestStack->getCurrentRequest()?->query->get('near'));
        if (null === $point || !$source instanceof GeolocatedInterface) {
            return null;
        }

        return PublicLocation::distanceKm($source->getLatitude(), $source->getLongitude(), $point);
    }
}
