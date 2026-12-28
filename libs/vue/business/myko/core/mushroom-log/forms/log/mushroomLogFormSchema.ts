import * as z from 'zod';

import {
  optionalChoice,
  optionalDay,
  optionalPositiveInteger,
  optionalText,
  requiredChoice,
  requiredText,
  type Translate,
} from '../../../common/forms/fields/fieldSchemas';

/**
 * The label and the zone, required, then the wood species, the cutting day, the diameter, the
 * length (whole centimetres, 1 or more) and the notes, optional. That the label is free among the
 * person's logs and that the zone is theirs only the API knows.
 */
export function mushroomLogFormSchema(t: Translate) {
  return z.object({
    label: requiredText(t('label_required')),
    zone: requiredChoice(t('zone_required')),
    woodSpecies: optionalChoice,
    cutAt: optionalDay,
    diameterCm: optionalPositiveInteger(t('size_invalid')),
    lengthCm: optionalPositiveInteger(t('size_invalid')),
    notes: optionalText,
  });
}
