<?php

namespace App\Api\State\Photo;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Api\Resource\AreaProposalPhoto\AreaProposalPhoto as AreaProposalPhotoResource;
use App\Api\Resource\AreaProposalPhoto\Dto\AreaProposalPhotoMove;
use App\Entity\AreaProposalPhoto;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;
use Symfony\Component\ObjectMapper\ObjectMapperInterface;

/**
 * Moves a ready photo to a rank among the proposal's ready ones, and numbers them all again
 * from 0. A pending photo has no rank yet: a 409.
 *
 * @implements ProcessorInterface<AreaProposalPhotoMove, AreaProposalPhotoResource>
 */
final readonly class MovePhotoProcessor implements ProcessorInterface
{
    public function __construct(
        private PhotoDraftGuard $draftGuard,
        private EntityManagerInterface $entityManager,
        private ObjectMapperInterface $objectMapper,
    ) {
    }

    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): AreaProposalPhotoResource
    {
        $photo = $context['read_data'] ?? null;
        if (!$photo instanceof AreaProposalPhoto) {
            throw new \LogicException(\sprintf('The "%s" operation must read the photo entity.', $operation->getName()));
        }
        $proposal = $this->draftGuard->check($photo->getProposal());
        if (!$photo->isReady()) {
            throw new ConflictHttpException('Only a ready photo moves: confirm it first.');
        }

        $others = array_values(array_filter($proposal->getReadyPhotos(), static fn (AreaProposalPhoto $other): bool => $other !== $photo));
        array_splice($others, min($data->position, \count($others)), 0, [$photo]);
        foreach ($others as $position => $each) {
            $each->setPosition($position);
        }
        $this->entityManager->flush();

        return $this->objectMapper->map($photo, AreaProposalPhotoResource::class);
    }
}
