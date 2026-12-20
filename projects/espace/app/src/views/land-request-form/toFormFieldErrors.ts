import type { AreaRequestCreateInput } from '@lychen/typescript-front-model-business/area/AreaRequest';

/** The API's name of each field of the form, where it differs from the front's. */
const API_FIELDS: Partial<Record<string, keyof AreaRequestCreateInput>> = {
  activities: 'activityCodes',
};

const FORM_FIELDS = new Set<string>([
  'title',
  'description',
  'minimalSurfaceRequested',
  'city',
  'activityCodes',
] satisfies (keyof AreaRequestCreateInput)[]);

/**
 * A 422's violations by the API's property path, as the form's fields: renamed where the API
 * names them otherwise, those of no field left out (the sentence above the button covers them).
 */
export function toFormFieldErrors(
  byPath: Record<string, string>,
): Partial<Record<keyof AreaRequestCreateInput, string>> {
  const errors: Partial<Record<keyof AreaRequestCreateInput, string>> = {};
  for (const [path, message] of Object.entries(byPath)) {
    const field = API_FIELDS[path] ?? path;
    if (FORM_FIELDS.has(field)) {
      errors[field as keyof AreaRequestCreateInput] ??= message;
    }
  }
  return errors;
}
