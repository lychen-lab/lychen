import type { Collection } from '@lychen/typescript-api-mapping/Collection';
import { toCollection } from '@lychen/typescript-api-mapping/mapping';
import type { ApiAreaMatchMessagesGetCollectionResponse } from '@lychen/typescript-espace-api-sdk/generated/espace-api';
import {
  toAreaMatchMessage,
  type AreaMatchMessageModel,
} from '../../area-match/toAreaMatchMessage';

/** The fields of each message this endpoint always gives. */
export type Member = AreaMatchMessageModel;

/** A page of a contact's messages, as the front's model. */
export function mapToModel(data: ApiAreaMatchMessagesGetCollectionResponse): Collection<Member> {
  return toCollection(data, toAreaMatchMessage);
}
