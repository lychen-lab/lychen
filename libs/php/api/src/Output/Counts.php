<?php

namespace Lychen\Api\Output;

/**
 * How many items of a collection hold each value of one field, under the collection's
 * filters: the output of `State\CountByProvider`.
 */
final readonly class Counts
{
    public function __construct(
        /**
         * The number of items per value of the field. A value no item holds is absent.
         *
         * @var array<string, int>
         */
        public array $counts,
        /** The number of items, whatever their value: the sum of the counts. */
        public int $total,
    ) {
    }
}
