import { type ObjectValues } from '@lychen/typescript-utils/transformers/ObjectValues';

/** The user's side of a contact. */
export const AREA_MATCH_ROLE = {
  /** The proposal's owner, who answers. */
  Owner: 'owner',
  /** The person looking for a space, who asked. */
  Requester: 'requester',
} as const;

export type AreaMatchRole = ObjectValues<typeof AREA_MATCH_ROLE>;
