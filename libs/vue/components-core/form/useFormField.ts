import { computed, inject } from 'vue';
import { FORM_FIELD_INJECTION_KEY, FORM_ITEM_INJECTION_KEY } from './injectionKeys';

/**
 * The words of a validation error: a validator gives a text, a Standard Schema (zod) an issue that
 * carries its `message`.
 */
function toErrorMessage(error: unknown): string | undefined {
  if (typeof error === 'string') return error;

  if (typeof error === 'object' && error !== null && 'message' in error) {
    return typeof error.message === 'string' ? error.message : undefined;
  }

  return undefined;
}

/**
 * The `<FormField>` and `<FormItem>` around a label, a control or a message: their ids, and the
 * field's first error. An error shows once the field is touched (changed or left) or the form
 * submitted, which touches every field: a form that opens says nothing before the person acts.
 */
export function useFormField() {
  const field = inject(FORM_FIELD_INJECTION_KEY);
  const id = inject(FORM_ITEM_INJECTION_KEY);

  if (!field) throw new Error('useFormField should be used within <FormField>');

  const error = computed(() => {
    const { isTouched, errors } = field.state.meta;

    return isTouched ? toErrorMessage(errors[0]) : undefined;
  });

  return {
    id,
    name: field.name,
    formItemId: `${id}-form-item`,
    formDescriptionId: `${id}-form-item-description`,
    formMessageId: `${id}-form-item-message`,
    error,
  };
}
