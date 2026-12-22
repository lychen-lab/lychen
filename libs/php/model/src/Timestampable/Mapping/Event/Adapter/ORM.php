<?php

namespace Lychen\UtilModel\Timestampable\Mapping\Event\Adapter;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping\ClassMetadata;
use Gedmo\Mapping\Event\Adapter\ORM as BaseAdapterORM;
use Gedmo\Mapping\Event\ClockAwareAdapterInterface;
use Gedmo\Timestampable\Mapping\Event\TimestampableAdapter;
use Psr\Clock\ClockInterface;

/**
 * Gives the current date, in UTC, as the PHP class that the column's type takes. Gedmo's own
 * adapter, which is final, gives a \DateTime to the immutable UTC type. Gedmo finds this class by
 * its name.
 */
final class ORM extends BaseAdapterORM implements TimestampableAdapter, ClockAwareAdapterInterface
{
    private ?ClockInterface $clock = null;

    public function setClock(ClockInterface $clock): void
    {
        $this->clock = $clock;
    }

    /**
     * @param ClassMetadata<object> $meta
     * @param string                $field
     */
    public function getDateValue($meta, $field): \DateTimeInterface
    {
        $now = ($this->clock?->now() ?? new \DateTimeImmutable())->setTimezone(new \DateTimeZone('UTC'));

        return Types::DATETIME_UTC_IMMUTABLE === $meta->getTypeOfField($field)
            ? $now
            : \DateTime::createFromImmutable($now);
    }
}
