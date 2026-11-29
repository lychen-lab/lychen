/** What the API said when it refused a request. */
export interface ApiRefusal {
  /** The HTTP status of the answer: 409 for a conflict, 422 for an input it does not accept. */
  status?: number;
  /** Its explanation, in the API's own words. */
  detail?: string;
}

/**
 * Reads what the API answered from the error an endpoint composable rejects with: the client
 * keeps the answer's body as the error's `cause` (`libs/typescript/api-client`). An error without
 * an answer (the network is down) gives an empty refusal.
 */
export function readApiRefusal(error: unknown): ApiRefusal {
  const body = error instanceof Error ? error.cause : undefined;
  if (typeof body !== 'object' || body === null) {
    return {};
  }
  const { status, detail } = body as { status?: unknown; detail?: unknown };
  return {
    status: typeof status === 'number' ? status : undefined,
    detail: typeof detail === 'string' ? detail : undefined,
  };
}
