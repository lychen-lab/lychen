<?php

namespace App\Api\State;

use ApiPlatform\Metadata\CollectionOperationInterface;
use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\Pagination\PaginatorInterface;
use ApiPlatform\State\Pagination\TraversablePaginator;
use ApiPlatform\State\ProviderInterface;
use App\Api\Output\Photo;
use App\Api\Resource\PublicAreaProposal\PublicAreaProposal;
use App\Api\Transform\ActivityCodes;
use App\Entity\AreaProposal;
use App\Geocoding\Coordinates;
use App\Geocoding\PublicLocation;
use App\Storage\PhotoDownloadUrls;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\Request;

/**
 * Reads published proposals with Doctrine's providers (filters, pagination, and
 * AreaVisibilityExtension's restriction), then maps each to PublicAreaProposal by hand: the
 * object mapper knows one class mapped from the entity, AreaProposal.
 *
 * @implements ProviderInterface<PublicAreaProposal>
 */
final readonly class PublicAreaProposalProvider implements ProviderInterface
{
    /**
     * @param ProviderInterface<object> $collectionProvider
     * @param ProviderInterface<object> $itemProvider
     */
    public function __construct(
        #[Autowire(service: 'api_platform.doctrine.orm.state.collection_provider')]
        private ProviderInterface $collectionProvider,
        #[Autowire(service: 'api_platform.doctrine.orm.state.item_provider')]
        private ProviderInterface $itemProvider,
        private PhotoDownloadUrls $urls,
    ) {
    }

    public function provide(Operation $operation, array $uriVariables = [], array $context = []): object|array|null
    {
        $request = $context['request'] ?? null;
        $near = Coordinates::fromString($request instanceof Request ? $request->query->get('near') : null);

        if (!$operation instanceof CollectionOperationInterface) {
            $proposal = $this->itemProvider->provide($operation, $uriVariables, $context);

            return $proposal instanceof AreaProposal ? $this->map($proposal, $near) : null;
        }

        $page = $this->collectionProvider->provide($operation, $uriVariables, $context);
        if (!$page instanceof PaginatorInterface) {
            throw new \LogicException('The public proposals are paginated.');
        }

        $resources = [];
        foreach ($page as $proposal) {
            if ($proposal instanceof AreaProposal) {
                $resources[] = $this->map($proposal, $near);
            }
        }

        return new TraversablePaginator(new \ArrayIterator($resources), $page->getCurrentPage(), $page->getItemsPerPage(), $page->getTotalItems());
    }

    private function map(AreaProposal $proposal, ?Coordinates $near): PublicAreaProposal
    {
        $resource = new PublicAreaProposal();
        $resource->uuid = $proposal->getUuid();
        $resource->createdAt = $proposal->getCreatedAt();
        $resource->title = $proposal->getTitle();
        $resource->description = $proposal->getDescription();
        $resource->surfaceToShare = $proposal->getSurfaceToShare();
        $resource->city = $proposal->getCity();
        $resource->postalCode = $proposal->getPostalCode();
        $resource->activities = ActivityCodes::fromActivities($proposal->getActivities());
        $resource->latitude = PublicLocation::round($proposal->getLatitude());
        $resource->longitude = PublicLocation::round($proposal->getLongitude());
        $resource->distance = null === $near ? null : PublicLocation::distanceKm($proposal->getLatitude(), $proposal->getLongitude(), $near);
        $resource->areaType = $proposal->getAreaType();
        $resource->waterAccess = $proposal->isWaterAccess();
        $resource->toolsAvailable = $proposal->isToolsAvailable();
        $resource->storageAvailable = $proposal->isStorageAvailable();
        $resource->accessibleForReducedMobility = $proposal->isAccessibleForReducedMobility();
        $resource->sunExposure = $proposal->getSunExposure();
        $resource->soilType = $proposal->getSoilType();
        $resource->compensation = $proposal->getCompensation();
        $resource->rules = $proposal->getRules();
        $resource->availableFrom = $proposal->getAvailableFrom();
        $resource->availableUntil = $proposal->getAvailableUntil();

        $photo = $proposal->getReadyPhotos()[0] ?? null;
        if (null !== $photo) {
            $resource->photo = new Photo((string) $photo->getUuid(), $this->urls->url((string) $photo->getObjectKey()));
        }

        return $resource;
    }
}
