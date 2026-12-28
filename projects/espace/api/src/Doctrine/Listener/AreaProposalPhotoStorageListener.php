<?php

namespace App\Doctrine\Listener;

use App\Entity\AreaProposalPhoto;
use App\Storage\PhotoStorage;
use Doctrine\Bundle\DoctrineBundle\Attribute\AsEntityListener;
use Doctrine\ORM\Events;
use Psr\Log\LoggerInterface;

/**
 * Removes a photo's object once the photo is gone from the database, its own removal or its
 * proposal's (cascade). A storage that fails to answer leaves an orphan object, logged, rather
 * than failing a removal already done.
 */
#[AsEntityListener(event: Events::postRemove, entity: AreaProposalPhoto::class)]
final readonly class AreaProposalPhotoStorageListener
{
    public function __construct(
        private PhotoStorage $storage,
        private LoggerInterface $logger,
    ) {
    }

    public function __invoke(AreaProposalPhoto $photo): void
    {
        $key = $photo->getObjectKey();
        if (null === $key) {
            return;
        }

        try {
            $this->storage->delete($key);
        } catch (\Throwable $exception) {
            $this->logger->error('The object {key} of a removed photo could not be removed: {message}', [
                'key' => $key,
                'message' => $exception->getMessage(),
            ]);
        }
    }
}
