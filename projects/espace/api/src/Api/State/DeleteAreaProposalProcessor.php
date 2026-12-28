<?php

namespace App\Api\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Entity\AreaProposal;
use App\Repository\AreaMatchRepository;
use Doctrine\DBAL\LockMode;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;

/**
 * Deletes a proposal nobody ever contacted its owner about. Its contacts and their messages would
 * go with it, and they are the other party's as well: a 409 then, whatever their place, archiving
 * being the way to withdraw it.
 *
 * @implements ProcessorInterface<AreaProposal, null>
 */
final readonly class DeleteAreaProposalProcessor implements ProcessorInterface
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private AreaMatchRepository $matches,
    ) {
    }

    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): null
    {
        // Not wrapInTransaction(), which closes the entity manager on a 409.
        $connection = $this->entityManager->getConnection();
        $connection->beginTransaction();
        try {
            // A contact being asked for holds the proposal's row until it is saved (its foreign
            // key), and none starts while this one is locked.
            $this->entityManager->lock($data, LockMode::PESSIMISTIC_WRITE);
            if ($this->matches->count(['proposal' => $data]) > 0) {
                throw new ConflictHttpException('People were in contact about this proposal, and their messages belong to them too: archive it instead.');
            }

            $this->entityManager->remove($data);
            $this->entityManager->flush();
            $connection->commit();
        } catch (\Throwable $exception) {
            if ($connection->isTransactionActive()) {
                $connection->rollBack();
            }

            throw $exception;
        }

        return null;
    }
}
