import { type ObjectValues } from '@lychen/typescript-utils/transformers/ObjectValues';

/** Where a land task stands, from to do to done. */
export const LAND_TASK_STATE = {
  ToBeDone: 'to_be_done',
  InProgress: 'in_progress',
  Done: 'done',
} as const;

export type LandTaskState = ObjectValues<typeof LAND_TASK_STATE>;

/**
 * A task to do on a land, possibly in one of its areas. Every field is optional: an endpoint
 * says which ones it gives, a component which ones it needs (`WithRequired`).
 */
export interface LandTask {
  id?: string;
  title?: string;
  startDate?: Date;
  dueDate?: Date;
  /** Undefined for a state this front does not know yet. */
  state?: LandTaskState;
  landId?: string;
  /** The area it is done in, if any. */
  landAreaId?: string;
  createdAt?: Date;
  updatedAt?: Date;
}

/** What the creation form gives, with the land the task belongs to. */
export interface LandTaskCreateInput {
  landId: NonNullable<LandTask['landId']>;
  title: NonNullable<LandTask['title']>;
  startDate?: LandTask['startDate'];
  dueDate?: LandTask['dueDate'];
  landAreaId?: LandTask['landAreaId'];
}

/** The fields to change; those left out are kept. */
export type LandTaskUpdateInput = Partial<Omit<LandTaskCreateInput, 'landId'>>;
