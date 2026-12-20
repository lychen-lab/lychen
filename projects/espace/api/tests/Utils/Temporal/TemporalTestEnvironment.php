<?php

declare(strict_types=1);

namespace App\Tests\Utils\Temporal;

use Symfony\Component\Process\Process;
use Temporal\Testing\TemporalServer;

/**
 * Temporal in the tests, started once for the whole run by the first workflow test:
 * the time-skipping test server (temporal-test-server, which the dev and test images
 * carry) at TEMPORAL_ADDRESS, and RoadRunner with the worker in the test
 * environment (.rr.test.yml). Stopped when PHPUnit exits.
 */
final class TemporalTestEnvironment
{
    private const int STARTUP_SECONDS = 60;

    /** @var list<Process> */
    private static array $processes = [];

    public static function start(): void
    {
        if ([] !== self::$processes) {
            return;
        }
        register_shutdown_function(self::stop(...));

        $address = TemporalServer::address();
        $server = self::launch(['temporal-test-server', (string) parse_url('tcp://'.$address, \PHP_URL_PORT), '--enable-time-skipping']);
        self::waitFor('the Temporal test server', $server, static function () use ($address): bool {
            $socket = @fsockopen('tcp://'.$address);
            if (false === $socket) {
                return false;
            }
            fclose($socket);

            return true;
        });

        $roadRunner = self::launch(['rr', 'serve', '-c', '.rr.test.yml']);
        self::waitFor('RoadRunner', $roadRunner, static function (): bool {
            $workers = new Process(['rr', 'workers', '-c', '.rr.test.yml'], \dirname(__DIR__, 3));
            $workers->run();

            return str_contains($workers->getOutput(), 'Workers of');
        });
    }

    public static function stop(): void
    {
        foreach (array_reverse(self::$processes) as $process) {
            $process->stop(5);
        }
        self::$processes = [];
    }

    /** @param list<string> $command */
    private static function launch(array $command): Process
    {
        $process = new Process($command, \dirname(__DIR__, 3), timeout: null);
        $process->start();
        self::$processes[] = $process;

        return $process;
    }

    /** @param callable(): bool $ready */
    private static function waitFor(string $name, Process $process, callable $ready): void
    {
        $deadline = microtime(true) + self::STARTUP_SECONDS;
        while (!$ready()) {
            if (!$process->isRunning() || microtime(true) > $deadline) {
                self::stop();
                throw new \RuntimeException(\sprintf("%s did not start:\n%s\n%s", $name, $process->getOutput(), $process->getErrorOutput()));
            }
            usleep(200_000);
        }
    }
}
