<?php

namespace Lychen\UtilModel\Timestampable;

use Gedmo\AbstractTrackingListener;
use Gedmo\Timestampable\Mapping\Event\TimestampableAdapter;

/**
 * Gedmo's TimestampableListener for the columns typed Types::DATETIME_UTC_*, which Gedmo refuses
 * (its list of types is closed). Gedmo looks for the mapping driver and the event adapter in the
 * namespace that the listener gives: this one's are in Mapping/.
 *
 * @extends AbstractTrackingListener<array<string, mixed>, TimestampableAdapter>
 */
final class TimestampableListener extends AbstractTrackingListener
{
    protected function getFieldValue($meta, $field, $eventAdapter): mixed
    {
        return $eventAdapter->getDateValue($meta, $field);
    }

    protected function getNamespace(): string
    {
        return __NAMESPACE__;
    }
}
