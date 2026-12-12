import { type ObjectValues } from '@lychen/typescript-utils/transformers/ObjectValues';

/** Where a land task stands, from to do to done. */
export const LAND_TASK_STATE = {
  ToBeDone: 'to_be_done',
  InProgress: 'in_progress',
  Done: 'done',
} as const;

export type LandTaskState = ObjectValues<typeof LAND_TASK_STATE>;
