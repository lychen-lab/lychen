<?php

namespace App\Api\State\AreaMatch;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use ApiPlatform\Validator\Exception\ValidationException;
use App\Api\Resource\AreaMatch\AreaMatch as AreaMatchResource;
use App\Api\Resource\AreaMatch\Dto\AreaMatchPost;
use App\Entity\AreaProposal;
use App\Entity\AreaRequest;
use App\Entity\Person;
use App\Repository\AreaMatchRepository;
use App\Workflow\AreaMatch\AreaMatchLifecycle;
use App\Workflow\AreaProposal\AreaProposalWorkflow;
use App\Workflow\AreaRequest\AreaRequestWorkflow;
use Doctrine\DBAL\Exception\UniqueConstraintViolationException;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\Clock\ClockInterface;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;
use Symfony\Component\HttpKernel\Exception\TooManyRequestsHttpException;
use Symfony\Component\ObjectMapper\ObjectMapperInterface;
use Symfony\Component\Security\Core\Exception\AccessDeniedException;
use Symfony\Component\Validator\ConstraintViolation;
use Symfony\Component\Validator\ConstraintViolationList;

/**
 * Asks a published proposal's owner for a contact. 422 for a proposal that is not published or
 * is the user's own, or a request that is not their own open one; 409 while their contact with
 * that proposal is going on; 429 past the day's limit.
 *
 * @implements ProcessorInterface<AreaMatchPost, AreaMatchResource>
 */
final readonly class CreateAreaMatchProcessor implements ProcessorInterface
{
    /** How many contacts a person may ask for in a day. */
    public const int DAILY_LIMIT = 10;

    public function __construct(
        private Security $security,
        private EntityManagerInterface $entityManager,
        private AreaMatchRepository $matches,
        private AreaMatchLifecycle $lifecycle,
        private ObjectMapperInterface $objectMapper,
        private ClockInterface $clock,
    ) {
    }

    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): AreaMatchResource
    {
        $user = $this->security->getUser();
        if (!$user instanceof Person) {
            throw new AccessDeniedException('Only a signed-in person may ask for a contact.');
        }
        // The token's user is not managed by this entity manager (stateless firewall).
        $requester = $this->entityManager->getReference(Person::class, $user->getId());

        if ($this->matches->countRequestedSince($requester, $this->clock->now()->modify('-1 day')) >= self::DAILY_LIMIT) {
            throw new TooManyRequestsHttpException(3600, \sprintf('%d contact requests a day at most: try again later.', self::DAILY_LIMIT));
        }

        $proposal = $this->entityManager->getRepository(AreaProposal::class)->findOneBy(['uuid' => $data->proposal]);
        if (null === $proposal || AreaProposalWorkflow::PLACE_PUBLISHED !== $proposal->getPlace()) {
            throw $this->violation($data, 'proposal', 'This proposal is not, or no longer, published.');
        }
        if ($proposal->getProposer()?->getId() === $user->getId()) {
            throw $this->violation($data, 'proposal', 'This proposal is your own.');
        }

        $request = null;
        if (null !== $data->request) {
            $request = $this->entityManager->getRepository(AreaRequest::class)->findOneBy(['uuid' => $data->request]);
            $isOpen = \in_array($request?->getPlace(), [AreaRequestWorkflow::PLACE_PENDING_VALIDATION, AreaRequestWorkflow::PLACE_ACTIVE], true);
            if (null === $request || $request->getRequester()->getId() !== $user->getId() || !$isOpen) {
                throw $this->violation($data, 'request', 'This request is not one of your open ones.');
            }
        }

        if ($this->matches->hasActive($proposal, $requester)) {
            throw new ConflictHttpException('Your contact with this proposal is already going on.');
        }

        $match = $this->lifecycle->request($proposal, $requester, trim($data->introduction), $request);
        $this->entityManager->persist($match);
        try {
            $this->entityManager->flush();
        } catch (UniqueConstraintViolationException) {
            // Two requests at once: the index of one active contact per pair took the other.
            throw new ConflictHttpException('Your contact with this proposal is already going on.');
        }

        return $this->objectMapper->map($match, AreaMatchResource::class);
    }

    private function violation(AreaMatchPost $data, string $path, string $message): ValidationException
    {
        return new ValidationException(new ConstraintViolationList([
            new ConstraintViolation($message, $message, [], $data, $path, $data->{$path}),
        ]));
    }
}
