<?php

namespace App\Api\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use ApiPlatform\Validator\Exception\ValidationException;
use App\Entity\AreaListingInterface;
use App\Workflow\AreaLifecycle;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;
use Symfony\Component\Validator\Validator\ValidatorInterface;

/**
 * Persists the content PATCH of a listing, which only a draft accepts: once submitted,
 * what moderation reads — and then publishes — must stay what it validated. Like a
 * transition the place does not allow, it is a 409 Conflict.
 *
 * The Patch DTO only holds what changes: what depends on several fields (the days of the
 * availability) is checked here, on the listing they were mapped onto, as a 422.
 *
 * It runs where the Doctrine persist processor would, after API Platform has mapped the
 * Patch DTO onto the entity: refusing here leaves those changes unflushed.
 *
 * @implements ProcessorInterface<object, object>
 */
final readonly class DraftContentProcessor implements ProcessorInterface
{
    public function __construct(
        // Persists the draft, geocoded again if its postal code or city changed.
        private GeolocateProcessor $persistProcessor,
        private AreaLifecycle $lifecycle,
        private ValidatorInterface $validator,
    ) {
    }

    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): object
    {
        if (!$data instanceof AreaListingInterface) {
            throw new \LogicException(\sprintf('The "%s" operation must hand an area listing entity over to %s.', $operation->getName(), self::class));
        }

        if (!$this->lifecycle->isEditable($data)) {
            throw new ConflictHttpException(\sprintf('Only a draft can be edited: this one is "%s".', $data->getPlace()));
        }

        $violations = $this->validator->validateProperty($data, 'availableUntil');
        if (\count($violations) > 0) {
            throw new ValidationException($violations);
        }

        return $this->persistProcessor->process($data, $operation, $uriVariables, $context);
    }
}
