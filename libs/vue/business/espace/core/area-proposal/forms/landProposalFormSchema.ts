import * as z from 'zod';
import { AREA_TYPE } from '../immutable/areaType';
import { COMPENSATION } from '../immutable/compensation';
import { SOIL_TYPE } from '../immutable/soilType';
import { SUN_EXPOSURE } from '../immutable/sunExposure';

/** The longest title and city, as the API takes them. */
export const LAND_PROPOSAL_TEXT_MAX_LENGTH = 255;

/** How many rules a proposal has at most, each of `LAND_PROPOSAL_TEXT_MAX_LENGTH` characters. */
export const LAND_PROPOSAL_RULES_MAX = 20;

/** The value of a select left on "not said". */
export const UNSPECIFIED = '';

/** The values of a yes / no / not said select. */
export const CHOICE = { Yes: 'yes', No: 'no' } as const;

/** A form's own `t`, which words the messages of its schema. */
export type Translate = (key: string, values?: Record<string, unknown>) => string;

function requiredText(message: string) {
  return z.string({ error: message }).trim().min(1, message);
}

function positiveInteger(messages: { required: string; invalid: string }) {
  return z.number({ error: messages.required }).int(messages.invalid).min(1, messages.invalid);
}

/** One of the constants, or null when not said. */
function optionalCode<T extends string>(constants: Readonly<Record<string, T>>) {
  const values: readonly string[] = Object.values(constants);
  function isCode(value: string): value is T {
    return values.includes(value);
  }
  return z
    .string()
    .optional()
    .transform((value): T | null => (value && isCode(value) ? value : null));
}

/** Yes, no, or null when not said. */
function optionalChoice() {
  return z
    .string()
    .optional()
    .transform((value) => (value === CHOICE.Yes ? true : value === CHOICE.No ? false : null));
}

/**
 * The rules of a proposal, those of the API (`AreaProposalPost`): a title and a city of at most
 * `LAND_PROPOSAL_TEXT_MAX_LENGTH` characters, a description, whole positive surfaces in m², a whole
 * altitude in metres, the codes of the activities it welcomes, and the optional details: a postal
 * code of 5 digits, codes and yes / no answers that may stay unsaid, rules one per line, a period
 * of availability that does not end before it starts. Its output is the body to send, of a creation
 * as of an edit: `null` leaves a detail unset, or clears it.
 */
export function landProposalFormSchema(t: Translate) {
  const tooLong = t('too_long', { max: LAND_PROPOSAL_TEXT_MAX_LENGTH });

  return z
    .object({
      title: requiredText(t('title_required')).max(LAND_PROPOSAL_TEXT_MAX_LENGTH, tooLong),
      description: requiredText(t('description_required')),
      surfaceTotal: positiveInteger({
        required: t('surface_total_required'),
        invalid: t('surface_invalid'),
      }),
      surfaceToShare: positiveInteger({
        required: t('surface_to_share_required'),
        invalid: t('surface_invalid'),
      }),
      city: requiredText(t('city_required')).max(LAND_PROPOSAL_TEXT_MAX_LENGTH, tooLong),
      altitude: z.number({ error: t('altitude_required') }).int(t('altitude_invalid')),
      activities: z.array(z.string()).default([]),
      postalCode: z
        .string()
        .trim()
        .optional()
        .refine((value) => !value || /^\d{5}$/.test(value), t('postal_code_invalid'))
        .transform((value) => value || null),
      areaType: optionalCode(AREA_TYPE),
      sunExposure: optionalCode(SUN_EXPOSURE),
      soilType: optionalCode(SOIL_TYPE),
      compensation: optionalCode(COMPENSATION),
      waterAccess: optionalChoice(),
      toolsAvailable: optionalChoice(),
      storageAvailable: optionalChoice(),
      accessibleForReducedMobility: optionalChoice(),
      // One rule per line, blank lines left out.
      rules: z
        .string()
        .optional()
        .transform((text) =>
          (text ?? '')
            .split('\n')
            .map((line) => line.trim())
            .filter(Boolean),
        )
        .pipe(
          z
            .array(z.string())
            // Checked on the list, not on its items: the form has one field for all the rules,
            // and an error on `rules[2]` would block it without a word.
            .refine(
              (rules) => rules.every((rule) => rule.length <= LAND_PROPOSAL_TEXT_MAX_LENGTH),
              tooLong,
            )
            .max(LAND_PROPOSAL_RULES_MAX, t('rules_too_many', { max: LAND_PROPOSAL_RULES_MAX })),
        ),
      availableFrom: z
        .string()
        .optional()
        .transform((value) => value || null),
      availableUntil: z
        .string()
        .optional()
        .transform((value) => value || null),
    })
    .refine(
      // Two calendar days, `YYYY-MM-DD`, compare as text.
      ({ availableFrom, availableUntil }) =>
        !availableFrom || !availableUntil || availableUntil >= availableFrom,
      { message: t('available_until_before_from'), path: ['availableUntil'] },
    );
}

/** What the form gives once it is valid: the body the API takes. */
export type LandProposalFormOutput = z.output<ReturnType<typeof landProposalFormSchema>>;

/** The values of the form's fields as they are typed, any of them still blank. */
export type LandProposalFormValues = Partial<z.input<ReturnType<typeof landProposalFormSchema>>>;
