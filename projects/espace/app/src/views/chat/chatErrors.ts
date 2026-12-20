import { readApiStatus } from '@lychen/typescript-api-client/readApiStatus';

/**
 * The message of a failed change of a contact, by the status the API answered with:
 * - 409: the contact moved meanwhile (the other party answered or withdrew, it expired); the
 *   composable's upkeep has refetched it, and the screen follows its new state.
 * - 404: the change is the other party's, or the contact is gone.
 * - anything else: a failure worth trying again.
 */
export function actionErrorKey(error: unknown): 'conflict' | 'not_allowed' | 'error' {
  const status = readApiStatus(error);
  if (status === 409) {
    return 'conflict';
  }
  return status === 404 ? 'not_allowed' : 'error';
}

/** The message of a message that did not go: the conversation closed (409), or a failure. */
export function sendErrorKey(error: unknown): 'send_closed' | 'send_error' {
  return readApiStatus(error) === 409 ? 'send_closed' : 'send_error';
}
