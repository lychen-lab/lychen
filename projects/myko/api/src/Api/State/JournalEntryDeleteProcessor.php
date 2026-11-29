<?php

namespace App\Api\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Entity\JournalEntry;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpKernel\Exception\UnprocessableEntityHttpException;

/**
 * Deletes a journal entry, unless it is a state change: the API wrote it, so it stays as the
 * log's history (422, as an attempt to write one). The operation is `map: false`, so it
 * receives the entity.
 *
 * @implements ProcessorInterface<JournalEntry, void>
 */
final readonly class JournalEntryDeleteProcessor implements ProcessorInterface
{
    /**
     * @param ProcessorInterface<JournalEntry, void> $removeProcessor
     */
    public function __construct(
        #[Autowire(service: 'api_platform.doctrine.orm.state.remove_processor')]
        private ProcessorInterface $removeProcessor,
    ) {
    }

    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): void
    {
        if (JournalEntry::STATE_CHANGE === $data->getKind()) {
            throw new UnprocessableEntityHttpException('A state change entry is written by the API and cannot be deleted.');
        }

        $this->removeProcessor->process($data, $operation, $uriVariables, $context);
    }
}
