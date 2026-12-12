import type { ApiLandRolesGetCollectionData } from '@lychen/typescript-tera-api-sdk/generated/tera-api';
import { createResourceQueryKeys } from '@lychen/vue-api-query/queryKeys';

// A list of roles is a land's: its filters stay undefined while the land is not known yet.
export const landRoleKeys = createResourceQueryKeys<
  ApiLandRolesGetCollectionData['query'] | undefined
>('tera', 'land-role');
