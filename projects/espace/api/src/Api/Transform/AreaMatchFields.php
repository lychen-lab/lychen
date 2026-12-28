<?php

namespace App\Api\Transform;

use App\Entity\AreaMatch;
use App\Entity\AreaMatchMessage;
use App\Entity\AreaProposal;
use App\Entity\AreaRequest;
use App\Entity\Person;
use Doctrine\Common\Collections\Collection;

/**
 * Object mapper transforms of a contact's related entities, given by their source property.
 */
final class AreaMatchFields
{
    public static function uuidOf(AreaProposal|AreaRequest|AreaMatch|null $entity): ?string
    {
        return null === $entity ? null : (string) $entity->getUuid();
    }

    public static function proposalTitle(?AreaProposal $proposal): ?string
    {
        return $proposal?->getTitle();
    }

    public static function proposalCity(?AreaProposal $proposal): ?string
    {
        return $proposal?->getCity();
    }

    public static function ownerGivenName(?AreaProposal $proposal): ?string
    {
        return $proposal?->getProposer()?->getGivenName();
    }

    public static function ownerFamilyName(?AreaProposal $proposal): ?string
    {
        return $proposal?->getProposer()?->getFamilyName();
    }

    /** How long a list's preview of the latest message is, in characters. */
    public const int PREVIEW_LENGTH = 140;

    /**
     * @param Collection<int, AreaMatchMessage>|null $messages ordered by date (the entity's OrderBy)
     */
    public static function lastMessage(?Collection $messages): ?string
    {
        $last = $messages?->last();
        if (!$last instanceof AreaMatchMessage) {
            return null;
        }
        $content = $last->getContent();

        return mb_strlen($content) > self::PREVIEW_LENGTH ? rtrim(mb_substr($content, 0, self::PREVIEW_LENGTH - 1)).'…' : $content;
    }

    /**
     * @param Collection<int, AreaMatchMessage>|null $messages ordered by date (the entity's OrderBy)
     */
    public static function lastMessageAt(?Collection $messages): ?\DateTimeImmutable
    {
        $last = $messages?->last();

        return $last instanceof AreaMatchMessage ? $last->getCreatedAt() : null;
    }

    public static function givenName(?Person $person): ?string
    {
        return $person?->getGivenName();
    }
}
