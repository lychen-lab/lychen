<?php

namespace App\Workflow\MushroomLog;

/**
 * The life of a mushroom log: prepared, incubating once inoculated, fruiting, then retired.
 *
 * start_fruiting and retire are exposed (MushroomLog's transition PATCHes); inoculate and
 * cancel_inoculation are applied by the API itself, when an inoculation is created or deleted.
 */
final class MushroomLogWorkflow
{
    public const string NAME = 'mushroom_log_lifecycle';

    public const string PLACE_PREPARED = 'prepared';
    public const string PLACE_INCUBATING = 'incubating';
    public const string PLACE_FRUITING = 'fruiting';
    public const string PLACE_RETIRED = 'retired';

    public const array PLACES = [
        self::PLACE_PREPARED,
        self::PLACE_INCUBATING,
        self::PLACE_FRUITING,
        self::PLACE_RETIRED,
    ];

    public const string TRANSITION_INOCULATE = 'inoculate';
    public const string TRANSITION_CANCEL_INOCULATION = 'cancel_inoculation';
    public const string TRANSITION_START_FRUITING = 'start_fruiting';
    public const string TRANSITION_RETIRE = 'retire';

    public const array TRANSITIONS = [
        self::TRANSITION_INOCULATE,
        self::TRANSITION_CANCEL_INOCULATION,
        self::TRANSITION_START_FRUITING,
        self::TRANSITION_RETIRE,
    ];
}
