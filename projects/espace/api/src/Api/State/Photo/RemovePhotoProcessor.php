<?php

namespace App\Api\State\Photo;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Entity\AreaProposalPhoto;
use Doctrine\ORM\EntityManagerInterface;

/**
 * Removes a photo of a draft, and closes the gap in the ranks of the others. Its object goes with
 * it (AreaProposalPhotoStorageListener).
 *
 * @implements ProcessorInterface<AreaProposalPhoto, null>
 */
final readonly class RemovePhotoProcessor implements ProcessorInterface
{
    public function __construct(
        private PhotoDraftGuard $draftGuard,
        private EntityManagerInterface $entityManager,
    ) {
    }

    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): null
    {
        $proposal = $this->draftGuard->check($data->getProposal());

        $proposal->removePhoto($data);
        $this->entityManager->remove($data);
        foreach ($proposal->getReadyPhotos() as $position => $photo) {
            $photo->setPosition($position);
        }
        $this->entityManager->flush();

        return null;
    }
}
