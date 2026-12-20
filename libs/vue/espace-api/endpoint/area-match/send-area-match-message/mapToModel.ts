import type { ApiAreaMatchesUuidmessagesPostResponse } from '@lychen/typescript-espace-api-sdk/generated/espace-api';
import { toAreaMatchMessage, type AreaMatchMessageModel } from '../toAreaMatchMessage';

/** The fields of the new message this endpoint always gives. */
export type Model = AreaMatchMessageModel;

/** The message just sent, as the front's model. */
export function mapToModel(data: ApiAreaMatchesUuidmessagesPostResponse): Model {
  return toAreaMatchMessage(data);
}
