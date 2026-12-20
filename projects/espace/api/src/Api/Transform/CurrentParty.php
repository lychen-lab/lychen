<?php

namespace App\Api\Transform;

use App\Entity\AreaMatch;
use App\Entity\AreaMatchMessage;
use App\Entity\Person;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\ObjectMapper\TransformCallableInterface;

/**
 * Object mapper transform of what a contact, or one of its messages, is to the current user:
 * their role in the contact (`owner`, `requester`), or whether they wrote the message. Null with
 * nobody signed in, as in a Mercure update, which reaches both parties: they refetch.
 *
 * @implements TransformCallableInterface<object, object>
 */
final readonly class CurrentParty implements TransformCallableInterface
{
    public const string OWNER = 'owner';
    public const string REQUESTER = 'requester';

    public function __construct(private Security $security)
    {
    }

    public function __invoke(mixed $value, object $source, ?object $target): string|bool|null
    {
        $user = $this->security->getUser();
        if (!$user instanceof Person) {
            return null;
        }

        if ($source instanceof AreaMatchMessage) {
            return $source->getAuthor()->getId() === $user->getId();
        }
        if (!$source instanceof AreaMatch) {
            return null;
        }

        return match (true) {
            $source->isOwner($user) => self::OWNER,
            $source->isRequester($user) => self::REQUESTER,
            default => null,
        };
    }
}
