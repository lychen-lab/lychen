import type {
  ApiAreaMatchesGetCollectionData,
  ApiAreaMatchMessagesGetCollectionData,
} from '@lychen/typescript-espace-api-sdk/generated/espace-api';
import { createResourceQueryKeys } from '@lychen/vue-api-query/queryKeys';

const keys = createResourceQueryKeys<ApiAreaMatchesGetCollectionData['query']>(
  'espace',
  'area-match',
);

export type AreaMatchMessagesQuery = Omit<
  NonNullable<ApiAreaMatchMessagesGetCollectionData['query']>,
  'match' | 'page'
>;

export const areaMatchKeys = {
  ...keys,
  /**
   * A contact's messages, page after page. Under its `detail(uuid)`, so that refetching a contact
   * refetches its conversation; `exact: true` refetches the contact alone.
   */
  messages: (uuid: string, query: AreaMatchMessagesQuery = {}) =>
    [...keys.detail(uuid), 'messages', query] as const,
};
