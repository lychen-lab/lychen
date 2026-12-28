import * as z from 'zod';

import {
  optionalText,
  requiredChoice,
  requiredText,
  type Translate,
} from '../../common/forms/fields/fieldSchemas';

/** The longest name and the longest supplier of a strain, as the API takes them. */
export const STRAIN_TEXT_MAX_LENGTH = 255;

/**
 * The species and the name, required, and an optional supplier and notes. The name and the supplier
 * are at most `STRAIN_TEXT_MAX_LENGTH` characters.
 */
export function strainFormSchema(t: Translate) {
  return z.object({
    fungusSpecies: requiredChoice(t('species_required')),
    name: requiredText(t('name_required')).max(
      STRAIN_TEXT_MAX_LENGTH,
      t('name_too_long', { max: STRAIN_TEXT_MAX_LENGTH }),
    ),
    supplier: z
      .string()
      .trim()
      .max(STRAIN_TEXT_MAX_LENGTH, t('supplier_too_long', { max: STRAIN_TEXT_MAX_LENGTH }))
      .optional()
      .transform((text) => text || undefined),
    notes: optionalText,
  });
}
