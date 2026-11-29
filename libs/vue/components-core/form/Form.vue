<template>
  <form
    novalidate
    @submit.prevent.stop="form.handleSubmit()"
  >
    <slot />
  </form>
</template>

<script lang="ts" setup>
import type { AnyFormApi } from '@tanstack/vue-form';
import { provide } from 'vue';
import { FORM_INJECTION_KEY } from './injectionKeys';

/**
 * A form of a TanStack form (`useForm` of `@tanstack/vue-form`): its `<FormField>`s register to
 * it, and submitting it runs `form.handleSubmit()`, which validates every field before
 * `onSubmit`. The browser's own validation is off: the form's validators check the fields.
 */
const props = defineProps<{ form: AnyFormApi }>();

provide(FORM_INJECTION_KEY, props.form);
</script>
