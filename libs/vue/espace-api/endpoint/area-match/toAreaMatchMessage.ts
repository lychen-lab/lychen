import type {
  AreaMatchAreaMatchMessageJsonld,
  AreaMatchMessageJsonld,
} from '@lychen/typescript-espace-api-sdk/generated/espace-api';
import { optional, required, toDate } from '@lychen/typescript-api-mapping/mapping';
import type { AreaMatchMessage } from '@lychen/typescript-front-model-business/area/AreaMatchMessage';
import type { WithRequired } from '@lychen/typescript-front-model-business/WithRequired';
import { toPersonName } from '../person';

/** The fields of a message every endpoint gives. */
export type AreaMatchMessageModel = WithRequired<AreaMatchMessage, 'id' | 'content'>;

/** A message as espace-api gives it, read or just sent, as the front's model. */
export function toAreaMatchMessage(
  data: AreaMatchMessageJsonld | AreaMatchAreaMatchMessageJsonld,
): AreaMatchMessageModel {
  return {
    id: required(data.uuid, 'area match message uuid'),
    matchId: optional(data.matchId),
    content: data.content ?? '',
    author: toPersonName(data.authorFirstName, undefined),
    mine: optional(data.mine),
    createdAt: toDate(data.createdAt),
    readAt: toDate(data.readAt),
  };
}
