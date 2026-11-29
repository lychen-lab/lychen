/**
 * The HTTP status the API answered with (409 for a conflict, say), read from the error an endpoint
 * composable rejects with: the client keeps the answer's body as the error's `cause`
 * (`libs/typescript/api-client`). Undefined when there is no answer (the network is down) or its
 * body has no status.
 */
export function readApiStatus(error: unknown): number | undefined {
  const body = error instanceof Error ? error.cause : undefined;
  if (typeof body !== 'object' || body === null) {
    return undefined;
  }
  const { status } = body as { status?: unknown };
  return typeof status === 'number' ? status : undefined;
}
