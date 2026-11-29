<?php

namespace App\Doctrine\Listener;

use App\Entity\Person;
use App\Entity\Zone;
use Doctrine\Bundle\DoctrineBundle\Attribute\AsEntityListener;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Events;
use Doctrine\Persistence\Event\LifecycleEventArgs;
use Symfony\Bundle\SecurityBundle\Security;

/**
 * Makes the current person the owner of the zone they create. A zone that already has an
 * owner (a factory, a story) keeps it.
 */
#[AsEntityListener(event: Events::prePersist, entity: Zone::class)]
final readonly class ZoneLinkOwnerListener
{
    public function __construct(private Security $security)
    {
    }

    /**
     * @param LifecycleEventArgs<EntityManagerInterface> $event
     */
    public function __invoke(Zone $zone, LifecycleEventArgs $event): void
    {
        if ($zone->getOwner()) {
            return;
        }

        $owner = $this->security->getUser();
        if (!$owner instanceof Person) {
            return;
        }

        // The authenticated user is not necessarily managed by this entity manager (the
        // firewall is stateless, so the token's user is never refreshed): link by reference.
        $entityManager = $event->getObjectManager();
        if (!$entityManager->contains($owner) && null !== $owner->getId()) {
            $owner = $entityManager->getReference(Person::class, $owner->getId());
        }

        $zone->setOwner($owner);
    }
}
