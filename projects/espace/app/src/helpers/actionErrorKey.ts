/**
 * The message of a failed owner action, by the status the API answered with:
 * - 409: the listing, a proposal or a request, moved meanwhile (submitted, published, sent
 *   back…). The composable's upkeep has already refetched it, and the actions on screen follow
 *   its new state.
 * - 404: the listing is not the user's. The API exposes no owner, so this page cannot tell before
 *   it asks: an owner action on someone else's listing (a published one, say, reached by its URL)
 *   is a 404, never a 403.
 * - anything else: a failure worth trying again.
 */
export function actionErrorKey(status: number | undefined): 'conflict' | 'not_yours' | 'error' {
  if (status === 409) {
    return 'conflict';
  }
  return status === 404 ? 'not_yours' : 'error';
}
