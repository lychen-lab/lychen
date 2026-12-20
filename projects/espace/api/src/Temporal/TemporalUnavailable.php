<?php

declare(strict_types=1);

namespace App\Temporal;

/** Temporal did not take the request: unreachable, or an answer other than the expected ones. */
final class TemporalUnavailable extends \RuntimeException
{
}
