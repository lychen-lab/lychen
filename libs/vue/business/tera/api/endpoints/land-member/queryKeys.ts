import type { ApiLandMembersGetCollectionData } from '@lychen/typescript-tera-api-sdk/generated/tera-api';
import { createResourceQueryKeys } from '@lychen/vue-api-query/queryKeys';

// A list of members is a land's: its filters stay undefined while the land is not known yet.
const keys = createResourceQueryKeys<ApiLandMembersGetCollectionData['query'] | undefined>(
  'tera',
  'land-member',
);

export const landMemberKeys = {
  ...keys,
  /**
   * The current user's own membership of a land. Under `details()`, so that whatever refetches
   * the members' items (a change of one, which may be the user's) refetches it too.
   */
  mine: (landUuid: string) => [...keys.details(), 'me', landUuid] as const,
};
