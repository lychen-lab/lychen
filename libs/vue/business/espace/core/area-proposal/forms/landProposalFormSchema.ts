import * as z from 'zod';

/** The longest title and city, as the API takes them. */
export const LAND_PROPOSAL_TEXT_MAX_LENGTH = 255;

/** A form's own `t`, which words the messages of its schema. */
export type Translate = (key: string, values?: Record<string, unknown>) => string;

function requiredText(message: string) {
  return z.string({ error: message }).trim().min(1, message);
}

function positiveInteger(messages: { required: string; invalid: string }) {
  return z.number({ error: messages.required }).int(messages.invalid).min(1, messages.invalid);
}

/**
 * The rules of a proposal, those of the API (`AreaProposalPost`): a title and a city of at most
 * `LAND_PROPOSAL_TEXT_MAX_LENGTH` characters, a description, whole positive surfaces in m², a whole
 * altitude in metres, and the codes of the activities it welcomes. Its output is the body to send, of
 * a creation as of an edit.
 */
export function landProposalFormSchema(t: Translate) {
  const tooLong = t('too_long', { max: LAND_PROPOSAL_TEXT_MAX_LENGTH });

  return z.object({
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
  });
}

/** What the form gives once it is valid: the body the API takes. */
export type LandProposalFormOutput = z.output<ReturnType<typeof landProposalFormSchema>>;

/** The values of the form's fields as they are typed, any of them still blank. */
export type LandProposalFormValues = Partial<z.input<ReturnType<typeof landProposalFormSchema>>>;
