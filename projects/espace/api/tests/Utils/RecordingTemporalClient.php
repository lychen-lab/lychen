<?php

declare(strict_types=1);

namespace App\Tests\Utils;

use App\Temporal\TemporalClient;
use App\Temporal\TemporalUnavailable;

/**
 * Temporal in the API's tests: the starts and signals the API sends, kept in a static
 * array that outlives the kernel the browser reboots, or refused when unavailable().
 */
final class RecordingTemporalClient implements TemporalClient
{
    /** @var list<list<string>> */
    private static array $calls = [];

    private static bool $unavailable = false;

    public static function reset(): void
    {
        self::$calls = [];
        self::$unavailable = false;
    }

    /** The next calls fail as when Temporal cannot be reached. */
    public static function unavailable(): void
    {
        self::$unavailable = true;
    }

    /** @return list<list<string>> each call: its method's name, then its arguments */
    public static function calls(): array
    {
        return self::$calls;
    }

    public function start(string $type, string $workflowId, string ...$ids): void
    {
        $this->record('start', $type, $workflowId, ...$ids);
    }

    public function signal(string $workflowId, string $signal, string ...$ids): void
    {
        $this->record('signal', $workflowId, $signal, ...$ids);
    }

    public function signalWithStart(string $type, string $workflowId, string $signal, string ...$ids): void
    {
        $this->record('signalWithStart', $type, $workflowId, $signal, ...$ids);
    }

    private function record(string ...$call): void
    {
        if (self::$unavailable) {
            throw new TemporalUnavailable('Temporal did not answer.');
        }
        self::$calls[] = array_values($call);
    }
}
