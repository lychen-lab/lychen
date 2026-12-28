<?php

namespace App\Api\State\AreaMatch;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Api\Resource\AreaMatchMessage\AreaMatchMessage as AreaMatchMessageResource;
use App\Api\Resource\AreaMatchMessage\Dto\AreaMatchMessagePost;
use App\Entity\AreaMatch;
use App\Entity\AreaMatchMessage;
use App\Entity\Person;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\Clock\ClockInterface;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;
use Symfony\Component\ObjectMapper\ObjectMapperInterface;

/**
 * Writes to the other party of a contact the user is part of (the provider read it, through
 * AreaMatchPartyExtension: 404 for anyone else). Only an accepted contact has a conversation:
 * 409 before, or once it ended otherwise.
 *
 * @implements ProcessorInterface<AreaMatchMessagePost, AreaMatchMessageResource>
 */
final readonly class SendAreaMatchMessageProcessor implements ProcessorInterface
{
    public function __construct(
        private Security $security,
        private EntityManagerInterface $entityManager,
        private ObjectMapperInterface $objectMapper,
        private ClockInterface $clock,
    ) {
    }

    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): AreaMatchMessageResource
    {
        $match = $context['read_data'] ?? null;
        $user = $this->security->getUser();
        if (!$match instanceof AreaMatch || !$user instanceof Person) {
            throw new \LogicException(\sprintf('The "%s" operation must read the contact, for a signed-in person: set read: true on it.', $operation->getName()));
        }
        if (!$match->isConversationOpen()) {
            throw new ConflictHttpException('Only an accepted contact has a conversation.');
        }

        $message = new AreaMatchMessage()
            ->setAuthor($this->entityManager->getReference(Person::class, $user->getId()))
            ->setContent(trim($data->content));
        $match->addMessage($message)->setLastActivityAt($this->clock->now());
        $this->entityManager->persist($message);
        $this->entityManager->flush();

        return $this->objectMapper->map($message, AreaMatchMessageResource::class);
    }
}
