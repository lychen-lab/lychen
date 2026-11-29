<?php

namespace App\Api\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Entity\Inoculation;
use App\Entity\Strain;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;

/**
 * Deletes a strain, unless an inoculation still uses it: the inoculation would be left without
 * a strain, so the person must change or delete it first (409 Conflict). The operation is
 * `map: false`, so it receives the entity.
 *
 * @implements ProcessorInterface<Strain, void>
 */
final readonly class StrainDeleteProcessor implements ProcessorInterface
{
    /**
     * @param ProcessorInterface<Strain, void> $removeProcessor
     */
    public function __construct(
        #[Autowire(service: 'api_platform.doctrine.orm.state.remove_processor')]
        private ProcessorInterface $removeProcessor,
        private EntityManagerInterface $entityManager,
    ) {
    }

    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): void
    {
        if (0 < $this->entityManager->getRepository(Inoculation::class)->count(['strain' => $data])) {
            throw new ConflictHttpException('A strain used by an inoculation cannot be deleted: change or delete the inoculation first.');
        }

        $this->removeProcessor->process($data, $operation, $uriVariables, $context);
    }
}
