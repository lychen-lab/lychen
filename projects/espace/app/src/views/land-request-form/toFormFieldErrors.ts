import type { LandRequestFormOutput } from '@lychen/vue-business-espace-core/area-request/forms/landRequestFormSchema';

const FORM_FIELDS = new Set<string>([
  'title',
  'description',
  'minimalSurfaceRequested',
  'city',
  'activities',
] satisfies (keyof LandRequestFormOutput)[]);

/**
 * The violations of a 422, by the API's property path, that the form has a field for: the sentence
 * above the button covers the others.
 */
export function toFormFieldErrors(
  byPath: Record<string, string>,
): Partial<Record<keyof LandRequestFormOutput, string>> {
  const errors: Partial<Record<keyof LandRequestFormOutput, string>> = {};
  for (const [field, message] of Object.entries(byPath)) {
    if (FORM_FIELDS.has(field)) {
      errors[field as keyof LandRequestFormOutput] ??= message;
    }
  }
  return errors;
}
