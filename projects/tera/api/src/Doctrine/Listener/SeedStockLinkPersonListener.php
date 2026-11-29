<?php

namespace App\Doctrine\Listener;

use App\Entity\Person;
use App\Entity\SeedStock;
use Doctrine\Bundle\DoctrineBundle\Attribute\AsEntityListener;
use Doctrine\ORM\Events;
use Symfony\Bundle\SecurityBundle\Security;

/**
 * A seed stock created through the API belongs to the person creating it: its input has no
 * person (Person is not an API resource), so no one can create a stock for someone else.
 */
#[AsEntityListener(event: Events::prePersist, entity: SeedStock::class)]
final readonly class SeedStockLinkPersonListener
{
    public function __construct(private Security $security)
    {
    }

    public function __invoke(SeedStock $seedStock): void
    {
        $user = $this->security->getUser();

        if (null === $seedStock->getPerson() && $user instanceof Person) {
            $seedStock->setPerson($user);
        }
    }
}
