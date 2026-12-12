import { type ObjectValues } from '@lychen/typescript-utils/transformers/ObjectValues';

/** How a land's owner and its gardeners would rather work: side by side or each on their own. */
export const LAND_INTERACTION_MODE = {
  Together: 'together',
  Alone: 'alone',
  NoPreference: 'no_preference',
  TogetherButNotAllTime: 'together_but_not_all_time',
} as const;

export type LandInteractionMode = ObjectValues<typeof LAND_INTERACTION_MODE>;
