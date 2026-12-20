<?php

declare(strict_types=1);

namespace App\Temporal;

/** No running workflow has the id a signal was sent to. */
final class WorkflowNotFound extends \RuntimeException
{
}
