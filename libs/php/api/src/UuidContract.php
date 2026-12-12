<?php

namespace Lychen\Api;

use Lychen\UtilModel\Interface\UuidIdentifiedInterface;
use Symfony\Component\Uid\Uuid;

/**
 * The uuid contract of the entities a resource links by uuid: lychen/model's
 * UuidIdentifiedInterface, which the entities built on its AbstractIdOrmAndUuidApiIdentified
 * implement.
 */
final class UuidContract
{
    /**
     * @param class-string $class
     */
    public static function isFulfilledBy(string $class): bool
    {
        return is_a($class, UuidIdentifiedInterface::class, true);
    }

    public static function uuidOf(object $entity): Uuid
    {
        if (!$entity instanceof UuidIdentifiedInterface) {
            throw new \LogicException(\sprintf('"%s" does not fulfill the uuid contract: it needs to implement %s.', $entity::class, UuidIdentifiedInterface::class));
        }

        return $entity->getUuid();
    }
}
