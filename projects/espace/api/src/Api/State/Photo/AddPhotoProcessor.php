<?php

namespace App\Api\State\Photo;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Api\Resource\AreaProposalPhoto\AreaProposalPhoto as AreaProposalPhotoResource;
use App\Api\Resource\AreaProposalPhoto\Dto\AreaProposalPhotoPost;
use App\Entity\AreaProposal;
use App\Entity\AreaProposalPhoto;
use App\Storage\PhotoRules;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpKernel\Exception\UnprocessableEntityHttpException;
use Symfony\Component\ObjectMapper\ObjectMapperInterface;

/**
 * Adds a pending photo to the draft proposal the provider read (its owner's only:
 * AreaVisibilityExtension), and answers with it, its upload URL included. The file goes
 * straight to the storage; ConfirmPhotoProcessor then checks it.
 *
 * @implements ProcessorInterface<AreaProposalPhotoPost, AreaProposalPhotoResource>
 */
final readonly class AddPhotoProcessor implements ProcessorInterface
{
    public function __construct(
        private PhotoDraftGuard $draftGuard,
        private EntityManagerInterface $entityManager,
        private ObjectMapperInterface $objectMapper,
    ) {
    }

    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): AreaProposalPhotoResource
    {
        $proposal = $context['read_data'] ?? null;
        if (!$proposal instanceof AreaProposal) {
            throw new \LogicException(\sprintf('The "%s" operation must read the proposal: set read: true on it.', $operation->getName()));
        }
        $this->draftGuard->check($proposal);

        if ($proposal->getPhotos()->count() >= PhotoRules::MAX_PHOTOS) {
            throw new UnprocessableEntityHttpException(\sprintf('A proposal has %d photos at most: remove one first.', PhotoRules::MAX_PHOTOS));
        }

        $photo = new AreaProposalPhoto();
        $photo
            ->setContentType($data->contentType)
            ->setSize($data->size)
            ->setPosition($proposal->getPhotos()->count())
            ->setObjectKey(\sprintf(
                'area-proposals/%s/%s.%s',
                $proposal->getUuid(),
                $photo->getUuid(),
                PhotoRules::CONTENT_TYPES[$data->contentType],
            ));
        $proposal->addPhoto($photo);

        $this->entityManager->persist($photo);
        $this->entityManager->flush();

        return $this->objectMapper->map($photo, AreaProposalPhotoResource::class);
    }
}
