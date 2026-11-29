<?php

namespace App\Api\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use ApiPlatform\Validator\ValidatorInterface;
use Symfony\Component\DependencyInjection\Attribute\AsDecorator;
use Symfony\Component\DependencyInjection\Attribute\AutowireDecorated;

/**
 * Validates an entity against its own constraints before Doctrine persists it, whatever the
 * write: a POST or PATCH, once its input is mapped onto the entity, or a workflow transition
 * (lychen/api's WorkflowTransitionProcessor persists through this service), once applied.
 *
 * API Platform validates the input DTO, what the client sent (required fields, choices,
 * lengths), never the entity. Some of tera's rules need the whole entity, whichever write
 * changes it, and stay on the entity: a task due before it starts (LandTask), roles of
 * another land (LandRolesBelongToLand), a second draft or published request of a person
 * (UniqueStatePerPerson) or proposal of a land (LandProposalOnlyOneStatePerLand). A violation
 * is a 422, as the input's own; nothing is flushed then, and a transition is rolled back.
 *
 * @implements ProcessorInterface<mixed, mixed>
 */
#[AsDecorator('api_platform.doctrine.orm.state.persist_processor')]
final readonly class ValidatingPersistProcessor implements ProcessorInterface
{
    /**
     * @param ProcessorInterface<mixed, mixed> $persistProcessor
     */
    public function __construct(
        #[AutowireDecorated]
        private ProcessorInterface $persistProcessor,
        private ValidatorInterface $validator,
    ) {
    }

    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): mixed
    {
        if (\is_object($data)) {
            $this->validator->validate($data);
        }

        return $this->persistProcessor->process($data, $operation, $uriVariables, $context);
    }
}
