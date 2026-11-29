<?php

namespace App\Api\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Entity\Zone;
use App\Repository\MushroomLogRepository;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;

/**
 * Deletes a zone, unless it still holds mushroom logs: they would be left without a zone, so
 * the person must move or delete them first (409 Conflict).
 *
 * @implements ProcessorInterface<Zone, void>
 */
final readonly class ZoneDeleteProcessor implements ProcessorInterface
{
    /**
     * @param ProcessorInterface<Zone, void> $removeProcessor
     */
    public function __construct(
        #[Autowire(service: 'api_platform.doctrine.orm.state.remove_processor')]
        private ProcessorInterface $removeProcessor,
        private MushroomLogRepository $logs,
    ) {
    }

    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): void
    {
        if (!$data instanceof Zone) {
            throw new \LogicException(\sprintf('The "%s" operation must hand a zone entity over to %s: set map: false on it.', $operation->getName(), self::class));
        }

        if (0 < $this->logs->count(['zone' => $data])) {
            throw new ConflictHttpException('A zone that holds mushroom logs cannot be deleted: move or delete them first.');
        }

        $this->removeProcessor->process($data, $operation, $uriVariables, $context);
    }
}
