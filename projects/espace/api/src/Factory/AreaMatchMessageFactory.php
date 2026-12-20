<?php

namespace App\Factory;

use App\Entity\AreaMatchMessage;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

/**
 * @extends PersistentObjectFactory<AreaMatchMessage>
 */
final class AreaMatchMessageFactory extends PersistentObjectFactory
{
    #[\Override]
    public static function class(): string
    {
        return AreaMatchMessage::class;
    }

    #[\Override]
    protected function defaults(): array|callable
    {
        return [
            'content' => self::faker()->sentence(),
        ];
    }
}
