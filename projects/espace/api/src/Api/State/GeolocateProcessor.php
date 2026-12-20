<?php

namespace App\Api\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Entity\GeolocatedInterface;
use App\Geocoding\Geocoder;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

/**
 * Persists a listing written through the API, geocoded first when its postal code or city
 * changed, or when it still has no coordinates (the geocoder failed the last time). A listing
 * without a postal code has none. Fixtures and other writes set their coordinates themselves.
 *
 * It runs where the Doctrine persist processor would, after API Platform has mapped the input
 * DTO onto the entity.
 *
 * @implements ProcessorInterface<object, object>
 */
final readonly class GeolocateProcessor implements ProcessorInterface
{
    /**
     * @param ProcessorInterface<object, object> $persistProcessor
     */
    public function __construct(
        #[Autowire(service: 'api_platform.doctrine.orm.state.persist_processor')]
        private ProcessorInterface $persistProcessor,
        private Geocoder $geocoder,
        private EntityManagerInterface $entityManager,
    ) {
    }

    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): object
    {
        if ($data instanceof GeolocatedInterface && $this->moved($data)) {
            $postalCode = $data->getPostalCode();
            $coordinates = null === $postalCode ? null : $this->geocoder->geocode($postalCode, $data->getCity());
            $data->setCoordinates($coordinates?->latitude, $coordinates?->longitude);
        }

        return $this->persistProcessor->process($data, $operation, $uriVariables, $context);
    }

    private function moved(GeolocatedInterface $listing): bool
    {
        // Empty for a new listing: it has always moved.
        $original = $this->entityManager->getUnitOfWork()->getOriginalEntityData($listing);

        return ($original['postalCode'] ?? null) !== $listing->getPostalCode()
            || ($original['city'] ?? null) !== $listing->getCity()
            || (null !== $listing->getPostalCode() && null === $listing->getLatitude());
    }
}
