import { readApiStatus } from '@lychen/typescript-api-client/readApiStatus';

/**
 * Whether a moderation transition failed because the listing was handled in the meantime,
 * by another moderator say: a 409 when it is still readable in its new place (published,
 * active), a 404 once it is not (a draft again, which only its owner reads).
 */
export function isAlreadyModerated(error: unknown): boolean {
  const status = readApiStatus(error);
  return status === 404 || status === 409;
}
