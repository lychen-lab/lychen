import type { ApiLandTasksGetCollectionData } from '@lychen/typescript-tera-api-sdk/generated/tera-api';
import { createResourceQueryKeys } from '@lychen/vue-api-query/queryKeys';

// A list of tasks is a land's: its filters stay undefined while the land is not known yet.
export const landTaskKeys = createResourceQueryKeys<
  ApiLandTasksGetCollectionData['query'] | undefined
>('tera', 'land-task');
