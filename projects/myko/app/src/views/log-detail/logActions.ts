import { oneOf } from '@lychen/typescript-utils/transformers/oneOf';
import {
  MUSHROOM_LOG_STATE,
  type MushroomLogState,
} from '@lychen/vue-business-myko-core/mushroom-log/immutable/mushroomLogState';

/** What a person can do to a log from its page. */
export const LOG_ACTION = {
  Inoculate: 'inoculate',
  Harvest: 'harvest',
  Journal: 'journal',
  StartFruiting: 'start_fruiting',
  Retire: 'retire',
} as const;

export type LogAction = (typeof LOG_ACTION)[keyof typeof LOG_ACTION];

// In the order the buttons show them. The lifecycle decides: a harvest is refused on a prepared or
// retired log, an inoculation only fits a prepared one, only an incubating log starts fruiting, and
// a retired log keeps its journal.
const ACTIONS_BY_STATE = {
  [MUSHROOM_LOG_STATE.Prepared]: [LOG_ACTION.Inoculate, LOG_ACTION.Journal, LOG_ACTION.Retire],
  [MUSHROOM_LOG_STATE.Incubating]: [
    LOG_ACTION.Harvest,
    LOG_ACTION.Journal,
    LOG_ACTION.StartFruiting,
    LOG_ACTION.Retire,
  ],
  [MUSHROOM_LOG_STATE.Fruiting]: [LOG_ACTION.Harvest, LOG_ACTION.Journal, LOG_ACTION.Retire],
  [MUSHROOM_LOG_STATE.Retired]: [LOG_ACTION.Journal],
} satisfies Record<MushroomLogState, LogAction[]>;

/** The actions a log in this state allows, none for a state this front does not know. */
export function logActionsFor(state?: string | null): readonly LogAction[] {
  const known = oneOf(MUSHROOM_LOG_STATE, state);
  return known ? ACTIONS_BY_STATE[known] : [];
}
