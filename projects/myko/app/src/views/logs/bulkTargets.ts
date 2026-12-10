import {
  MUSHROOM_LOG_STATE,
  type MushroomLogState,
} from '@lychen/typescript-front-model-business/mushroom/MushroomLog';

/** What a person can write on every selected log at once. */
export const BULK_ACTION = {
  Journal: 'journal',
  Inoculate: 'inoculate',
} as const;

export type BulkAction = (typeof BULK_ACTION)[keyof typeof BULK_ACTION];

/**
 * The selected logs an entry reaches, and the ones it leaves out, each in the order of the
 * selection. A journal entry fits any log; an inoculation only a prepared one, the lifecycle
 * refusing it on the others.
 */
export function bulkTargets<Log extends { state?: MushroomLogState }>(
  action: BulkAction,
  logs: readonly Log[],
) {
  function reached(log: Log) {
    return action === BULK_ACTION.Journal || log.state === MUSHROOM_LOG_STATE.Prepared;
  }

  return { targets: logs.filter(reached), ignored: logs.filter((log) => !reached(log)) };
}
