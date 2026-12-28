import type { LandProposalFormOutput } from '@lychen/vue-business-espace-core/area-proposal/forms/landProposalFormSchema';

const FORM_FIELDS = new Set<string>([
  'title',
  'description',
  'surfaceTotal',
  'surfaceToShare',
  'city',
  'altitude',
  'activities',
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
] satisfies (keyof LandProposalFormOutput)[]);

/**
 * The violations of a 422, by the API's property path, that the form has a field for, an item's
 * (`rules[2]`) on its list: the sentence above the button covers the others.
 */
export function toFormFieldErrors(
  byPath: Record<string, string>,
): Partial<Record<keyof LandProposalFormOutput, string>> {
  const errors: Partial<Record<keyof LandProposalFormOutput, string>> = {};
  for (const [path, message] of Object.entries(byPath)) {
    const field = path.replace(/\[\d+\]$/, '');
    if (FORM_FIELDS.has(field)) {
      errors[field as keyof LandProposalFormOutput] ??= message;
    }
  }
  return errors;
}
