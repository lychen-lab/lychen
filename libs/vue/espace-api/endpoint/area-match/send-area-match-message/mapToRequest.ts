import type { ApiAreaMatchesUuidmessagesPostData } from '@lychen/typescript-espace-api-sdk/generated/espace-api';
import type { AreaMatchMessageInput } from '@lychen/typescript-front-model-business/area/AreaMatchMessage';

export interface SendAreaMatchMessageVariables extends AreaMatchMessageInput {
  /** The contact to write in. */
  matchId: string;
}

/** The message box's value, as espace-api's request. */
export function mapToRequest(
  variables: SendAreaMatchMessageVariables,
): Omit<ApiAreaMatchesUuidmessagesPostData, 'url'> {
  return { path: { uuid: variables.matchId }, body: { content: variables.content } };
}
