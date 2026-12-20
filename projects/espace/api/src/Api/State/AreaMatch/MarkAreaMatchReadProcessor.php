<?php

namespace App\Api\State\AreaMatch;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Api\Resource\AreaMatch\AreaMatch as AreaMatchResource;
use App\Entity\AreaMatch;
use App\Entity\Person;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\Clock\ClockInterface;
use Symfony\Component\ObjectMapper\ObjectMapperInterface;

/**
 * Marks the other party's unread messages of the contact as read by the user, now, and answers
 * with the contact.
 *
 * @implements ProcessorInterface<AreaMatch, AreaMatchResource>
 */
final readonly class MarkAreaMatchReadProcessor implements ProcessorInterface
{
    public function __construct(
        private Security $security,
        private EntityManagerInterface $entityManager,
        private ObjectMapperInterface $objectMapper,
        private ClockInterface $clock,
    ) {
    }

    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): AreaMatchResource
    {
        $user = $this->security->getUser();
        if (!$user instanceof Person) {
            throw new \LogicException('Only a signed-in person reads messages.');
        }

        $now = $this->clock->now();
        foreach ($data->getMessages() as $message) {
            if (null === $message->getReadAt() && $message->getAuthor()->getId() !== $user->getId()) {
                $message->setReadAt($now);
            }
        }
        $this->entityManager->flush();

        return $this->objectMapper->map($data, AreaMatchResource::class);
    }
}
