import * as z from 'zod';

import {
  optionalText,
  requiredChoice,
  requiredText,
  type Translate,
} from '../form-field/fieldSchemas';

/** The species and the name, required, and an optional supplier and notes. */
export function strainFormSchema(t: Translate) {
  return z.object({
    fungusSpecies: requiredChoice(t('species_required')),
    name: requiredText(t('name_required')),
    supplier: optionalText,
    notes: optionalText,
  });
}
