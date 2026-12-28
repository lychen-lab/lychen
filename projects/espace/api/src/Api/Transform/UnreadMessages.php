<?php

namespace App\Api\Transform;

use App\Entity\AreaMatch;
use App\Entity\Person;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\ObjectMapper\TransformCallableInterface;

/**
 * Object mapper transform of how many messages of a contact the current user has not read: the
 * other party's. Null with nobody signed in (a Mercure update).
 *
 * @implements TransformCallableInterface<object, object>
 */
final readonly class UnreadMessages implements TransformCallableInterface
{
    public function __construct(private Security $security)
    {
    }

    public function __invoke(mixed $value, object $source, ?object $target): ?int
    {
        $user = $this->security->getUser();

        return $user instanceof Person && $source instanceof AreaMatch ? $source->countUnreadFor($user) : null;
    }
}
