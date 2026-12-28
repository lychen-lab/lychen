<?php

// The Temporal worker, which RoadRunner runs (.rr.yml: `rr serve -c .rr.yml`, the
// temporal-worker service of compose.yml): App\Temporal\Worker\TemporalWorker, booted
// in the environment of APP_ENV. RoadRunner talks to it over STDIN and STDOUT: nothing
// else may write there (logs go to stderr or files).

use App\Kernel;
use App\Temporal\Worker\TemporalWorker;

require_once dirname(__DIR__).'/vendor/autoload_runtime.php';

return static function (array $context): Closure {
    $kernel = new Kernel($context['APP_ENV'], (bool) $context['APP_DEBUG']);

    return static function () use ($kernel): int {
        $kernel->boot();
        $worker = $kernel->getContainer()->get(TemporalWorker::class);
        assert($worker instanceof TemporalWorker);
        $worker->run();

        return 0;
    };
};
