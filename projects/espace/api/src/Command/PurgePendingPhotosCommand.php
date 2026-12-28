<?php

namespace App\Command;

use App\Entity\AreaProposalPhoto;
use App\Entity\Enum\PhotoStatus;
use App\Storage\PhotoRules;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Style\SymfonyStyle;

/**
 * Removes the photos whose upload never came, with whatever reached the storage
 * (AreaProposalPhotoStorageListener): run it every hour or so (a Dokploy schedule).
 */
#[AsCommand(name: 'app:area-proposal-photos:purge-pending', description: 'Removes the photos still pending an hour after their upload URL was given.')]
final readonly class PurgePendingPhotosCommand
{
    public function __construct(private EntityManagerInterface $entityManager)
    {
    }

    public function __invoke(SymfonyStyle $io): int
    {
        $abandoned = $this->entityManager->createQueryBuilder()
            ->select('photo')
            ->from(AreaProposalPhoto::class, 'photo')
            ->where('photo.status = :pending')
            ->andWhere('photo.createdAt < :before')
            ->setParameter('pending', PhotoStatus::Pending)
            ->setParameter('before', new \DateTimeImmutable('-'.PhotoRules::PENDING_TTL), Types::DATETIME_UTC_IMMUTABLE)
            ->getQuery()
            ->toIterable();

        $count = 0;
        foreach ($abandoned as $photo) {
            if ($photo instanceof AreaProposalPhoto) {
                $photo->getProposal()?->removePhoto($photo);
                $this->entityManager->remove($photo);
                ++$count;
            }
        }
        $this->entityManager->flush();

        $io->success(\sprintf('%d pending photo(s) removed.', $count));

        return 0;
    }
}
