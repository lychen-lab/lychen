<template>
  <slot
    :field="field"
    :state="field.state"
  />
</template>

<script lang="ts" setup>
import { type AnyFieldApi, useField } from '@tanstack/vue-form';
import { inject, provide } from 'vue';
import { FORM_FIELD_INJECTION_KEY, FORM_INJECTION_KEY } from './injectionKeys';
import type { FormFieldValidators } from './types';

/**
 * A field of the `<Form>` around it, by its `name` in the form's values (`inoculation.strain` for
 * a nested one). Its slot binds the control to the TanStack field: `field.state.value`,
 * `field.handleChange(value)` and `field.handleBlur()`. The form's validators check it, and so do
 * its own `validators`.
 */
const props = defineProps<{
  name: string;
  validators?: FormFieldValidators;
}>();

defineSlots<{
  default(props: { field: AnyFieldApi; state: AnyFieldApi['state'] }): unknown;
}>();

const form = inject(FORM_INJECTION_KEY);

if (!form) throw new Error('<FormField> should be used within <Form>');

const { api: field } = useField({ form, name: props.name, validators: props.validators });

provide(FORM_FIELD_INJECTION_KEY, field);
</script>
