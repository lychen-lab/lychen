<?php

namespace App\Api\Transform;

use App\Entity\AreaProposal;
use App\Entity\Person;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\ObjectMapper\TransformCallableInterface;

/**
 * Object mapper transform of whether the current user proposed the proposal: a screen offers to
 * contact the owner of someone else's only. Null with nobody signed in, and blanked in a Mercure
 * update, which every subscriber receives.
 *
 * @implements TransformCallableInterface<object, object>
 */
final readonly class OwnedByCurrentUser implements TransformCallableInterface
{
    public function __construct(private Security $security)
    {
    }

    public function __invoke(mixed $value, object $source, ?object $target): ?bool
    {
        $user = $this->security->getUser();
        if (!$user instanceof Person || !$source instanceof AreaProposal) {
            return null;
        }

        return $source->getProposer()?->getId() === $user->getId();
    }
}
