import type { AreaProposalCreateInput } from '@lychen/typescript-front-model-business/area/AreaProposal';

/** The API's name of each field of the form, where it differs from the front's. */
const API_FIELDS: Partial<Record<string, keyof AreaProposalCreateInput>> = {
  activities: 'activityCodes',
};

const FORM_FIELDS = new Set<string>([
  'title',
  'description',
  'surfaceTotal',
  'surfaceToShare',
  'city',
  'altitude',
  'activityCodes',
  'postalCode',
  'areaType',
  'sunExposure',
  'soilType',
  'compensation',
  'waterAccess',
  'toolsAvailable',
  'storageAvailable',
  'accessibleForReducedMobility',
  'rules',
  'availableFrom',
  'availableUntil',
] satisfies (keyof AreaProposalCreateInput)[]);

/**
 * A 422's violations by the API's property path, as the form's fields: renamed where the API
 * names them otherwise, an item's (`rules[2]`) on its list, those of no field left out (the
 * sentence above the button covers them).
 */
export function toFormFieldErrors(
  byPath: Record<string, string>,
): Partial<Record<keyof AreaProposalCreateInput, string>> {
  const errors: Partial<Record<keyof AreaProposalCreateInput, string>> = {};
  for (const [path, message] of Object.entries(byPath)) {
    const property = path.replace(/\[\d+\]$/, '');
    const field = API_FIELDS[property] ?? property;
    if (FORM_FIELDS.has(field)) {
      errors[field as keyof AreaProposalCreateInput] ??= message;
    }
  }
  return errors;
}
