import type {
  ApiLandRequestsGetCollectionData,
  ApiLandRequestspublicGetCollectionData,
} from '@lychen/typescript-tera-api-sdk/generated/tera-api';
import { createResourceQueryKeys } from '@lychen/vue-api-query/queryKeys';

const keys = createResourceQueryKeys<ApiLandRequestsGetCollectionData['query']>(
  'tera',
  'land-request',
);

export const landRequestKeys = {
  ...keys,
  /**
   * The published requests of the other people. Under `lists()`, so that whatever refetches the
   * lists (a mutation's upkeep) refetches them too.
   */
  public: (filters: ApiLandRequestspublicGetCollectionData['query']) =>
    [...keys.lists(), 'public', filters] as const,
};
