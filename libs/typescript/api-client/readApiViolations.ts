/** A rule of the API a request broke: on which field (`label`), in the API's words. */
export interface ApiViolation {
  propertyPath: string;
  message: string;
  /** Which rule, the same in every language (`NOT_UNIQUE_CODE`). */
  code?: string;
}

/** Symfony's code for a value already taken (UniqueEntity): a label another log already has. */
export const NOT_UNIQUE_CODE = '23bd9dbf-6b9b-41cd-a99e-4844bcf3077f';

/**
 * The violations of a 422 the API answered with (API Platform's `violations`), read from the error
 * an endpoint composable rejects with: httpStatusError (interceptors.ts) keeps the answer's body as
 * the error's `cause`. Empty for any other error.
 */
export function readApiViolations(error: unknown): ApiViolation[] {
  const body = error instanceof Error ? error.cause : undefined;
  if (typeof body !== 'object' || body === null) {
    return [];
  }
  const { violations } = body as { violations?: unknown };

  return Array.isArray(violations)
    ? violations.filter(
        (violation): violation is ApiViolation =>
          typeof violation?.propertyPath === 'string' && typeof violation?.message === 'string',
      )
    : [];
}

/**
 * The violations by field, the first one of each, for a form to show on its fields. The API words
 * its rules in one language: `byCode` gives the message of a rule in the person's, by its code,
 * e.g. `readApiFieldErrors(error, { [NOT_UNIQUE_CODE]: t('label_taken') })`.
 */
export function readApiFieldErrors(
  error: unknown,
  byCode: Partial<Record<string, string>> = {},
): Record<string, string> {
  const errors: Record<string, string> = {};
  for (const { propertyPath, message, code } of readApiViolations(error)) {
    errors[propertyPath] ??= (code === undefined ? undefined : byCode[code]) ?? message;
  }
  return errors;
}
