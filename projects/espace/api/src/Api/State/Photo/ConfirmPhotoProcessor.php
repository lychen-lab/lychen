<?php

namespace App\Api\State\Photo;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Api\Resource\AreaProposalPhoto\AreaProposalPhoto as AreaProposalPhotoResource;
use App\Entity\AreaProposal;
use App\Entity\AreaProposalPhoto;
use App\Entity\Enum\PhotoStatus;
use App\Storage\PhotoMetadata;
use App\Storage\PhotoRules;
use App\Storage\PhotoStorage;
use Doctrine\DBAL\LockMode;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;
use Symfony\Component\HttpKernel\Exception\UnprocessableEntityHttpException;
use Symfony\Component\ObjectMapper\ObjectMapperInterface;
use Symfony\Component\Uid\Uuid;

/**
 * Checks what the browser uploaded for a pending photo, then shows a copy of it without its
 * metadata (PhotoMetadata). Nothing there yet is a 409, the upload may still come; a file other
 * than the one announced (size, type), or that is no such image, is removed, and a 422.
 * Confirming a ready photo changes nothing.
 *
 * The copy goes under a key of its own: the upload URL holds until it expires, even after the
 * confirmation, and nothing it still brings may reach what is shown.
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
        private LoggerInterface $logger,
    ) {
    }

    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): AreaProposalPhotoResource
    {
        $proposal = $this->draftGuard->check($data->getProposal());

        if (!$data->isReady()) {
            $this->confirm($data, $proposal);
        }

        return $this->objectMapper->map($data, AreaProposalPhotoResource::class);
    }

    private function confirm(AreaProposalPhoto $photo, AreaProposal $proposal): void
    {
        $uploadKey = (string) $photo->getObjectKey();
        $contentType = (string) $photo->getContentType();
        $content = $this->cleanUpload($photo, $uploadKey, $contentType);

        $shownKey = \sprintf('photos/%s/%s.%s', $proposal->getUuid(), Uuid::v4(), PhotoRules::CONTENT_TYPES[$contentType]);
        $this->storage->write($shownKey, $content, $contentType);
        try {
            $isShown = $this->show($photo, $proposal, $shownKey, \strlen($content));
        } catch (\Throwable $exception) {
            $this->remove($shownKey);

            throw $exception;
        }

        $this->remove($isShown ? $uploadKey : $shownKey);
    }

    private function cleanUpload(AreaProposalPhoto $photo, string $key, string $contentType): string
    {
        $stored = $this->storage->head($key);
        if (null === $stored) {
            throw new ConflictHttpException('Nothing was uploaded for this photo yet: PUT the file to its uploadUrl first.');
        }

        $size = (int) $photo->getSize();
        if ($stored->size !== $size || $stored->size > PhotoRules::MAX_SIZE || $stored->contentType !== $contentType) {
            $this->storage->delete($key);

            throw new UnprocessableEntityHttpException(\sprintf('The file uploaded (%d bytes, %s) is not the one announced (%d bytes, %s): it was removed, upload it again.', $stored->size, $stored->contentType ?? 'no type', $size, $contentType));
        }

        // No more than what was checked, should another file have come since.
        $content = $this->storage->read($key, $size);
        $clean = null === $content ? null : PhotoMetadata::strip($content, $contentType);
        if (null === $clean) {
            $this->storage->delete($key);

            throw new UnprocessableEntityHttpException(\sprintf('The file uploaded cannot be read as an image (%s): it was removed, upload it again.', $contentType));
        }

        return $clean;
    }

    /**
     * Makes the photo ready, unless another request did meanwhile: whether this one did. The
     * proposal's row is locked, as a transition does: it may have been submitted while the
     * storage answered.
     */
    private function show(AreaProposalPhoto $photo, AreaProposal $proposal, string $key, int $size): bool
    {
        // Not wrapInTransaction(), which closes the entity manager on a 409.
        $connection = $this->entityManager->getConnection();
        $connection->beginTransaction();
        try {
            $this->entityManager->lock($proposal, LockMode::PESSIMISTIC_WRITE);
            $this->entityManager->refresh($proposal);
            $this->entityManager->refresh($photo);
            $this->draftGuard->check($proposal);

            $isPending = !$photo->isReady();
            if ($isPending) {
                $photo
                    ->setObjectKey($key)
                    ->setSize($size)
                    // Last of the ready ones, whatever was confirmed meanwhile.
                    ->setPosition(\count($proposal->getReadyPhotos()))
                    ->setStatus(PhotoStatus::Ready);
                $this->entityManager->flush();
            }
            $connection->commit();

            return $isPending;
        } catch (\Throwable $exception) {
            if ($connection->isTransactionActive()) {
                $connection->rollBack();
            }

            throw $exception;
        }
    }

    /** What is left behind is an orphan, which no photo shows: no reason to fail. */
    private function remove(string $key): void
    {
        try {
            $this->storage->delete($key);
        } catch (\Throwable $exception) {
            $this->logger->error('The object {key}, which no photo needs, could not be removed: {message}', [
                'key' => $key,
                'message' => $exception->getMessage(),
            ]);
        }
    }
}
