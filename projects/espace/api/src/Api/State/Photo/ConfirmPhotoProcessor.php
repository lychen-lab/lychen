<?php

namespace App\Api\State\Photo;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Api\Resource\AreaProposalPhoto\AreaProposalPhoto as AreaProposalPhotoResource;
use App\Entity\AreaProposalPhoto;
use App\Entity\Enum\PhotoStatus;
use App\Storage\PhotoRules;
use App\Storage\PhotoStorage;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;
use Symfony\Component\HttpKernel\Exception\UnprocessableEntityHttpException;
use Symfony\Component\ObjectMapper\ObjectMapperInterface;

/**
 * Checks what the browser uploaded for a pending photo, then shows it. Nothing there yet is a
 * 409, the upload may still come; a file other than the one announced (size, type) is removed,
 * and a 422. Confirming a ready photo changes nothing.
 *
 * @implements ProcessorInterface<AreaProposalPhoto, AreaProposalPhotoResource>
 */
final readonly class ConfirmPhotoProcessor implements ProcessorInterface
{
    public function __construct(
        private PhotoDraftGuard $draftGuard,
        private PhotoStorage $storage,
        private EntityManagerInterface $entityManager,
        private ObjectMapperInterface $objectMapper,
    ) {
    }

    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): AreaProposalPhotoResource
    {
        $this->draftGuard->check($data->getProposal());

        if (!$data->isReady()) {
            $this->confirm($data);
        }

        return $this->objectMapper->map($data, AreaProposalPhotoResource::class);
    }

    private function confirm(AreaProposalPhoto $photo): void
    {
        $key = (string) $photo->getObjectKey();
        $stored = $this->storage->head($key);
        if (null === $stored) {
            throw new ConflictHttpException('Nothing was uploaded for this photo yet: PUT the file to its uploadUrl first.');
        }

        if ($stored->size !== $photo->getSize() || $stored->size > PhotoRules::MAX_SIZE || $stored->contentType !== $photo->getContentType()) {
            $this->storage->delete($key);

            throw new UnprocessableEntityHttpException(\sprintf('The file uploaded (%d bytes, %s) is not the one announced (%d bytes, %s): it was removed, upload it again.', $stored->size, $stored->contentType ?? 'no type', $photo->getSize(), $photo->getContentType()));
        }

        $proposal = $photo->getProposal();
        $photo
            ->setStatus(PhotoStatus::Ready)
            // Last of the ready ones, whatever was confirmed meanwhile.
            ->setPosition(null === $proposal ? 0 : \count($proposal->getReadyPhotos()));
        $this->entityManager->flush();
    }
}
