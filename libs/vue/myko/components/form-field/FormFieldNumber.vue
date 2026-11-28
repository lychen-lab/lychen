<template>
  <FormField
    v-slot="{ value, handleChange }"
    :name="name"
  >
    <FormItem>
      <FormLabel>{{ label }}</FormLabel>
      <NumberField
        :model-value="value"
        :min="min"
        :max="max"
        @update:model-value="handleChange"
      >
        <NumberFieldContent>
          <NumberFieldDecrement />
          <FormControl>
            <NumberFieldInput />
          </FormControl>
          <NumberFieldIncrement />
        </NumberFieldContent>
      </NumberField>
      <FormMessage />
    </FormItem>
  </FormField>
</template>

<script lang="ts" setup>
import {
  FormControl,
  FormField,
  FormItem,
  FormLabel,
  FormMessage,
} from '@lychen/vue-components-core/form';
import {
  NumberField,
  NumberFieldContent,
  NumberFieldDecrement,
  NumberFieldIncrement,
  NumberFieldInput,
} from '@lychen/vue-components-core/number-field';

/** A number field of a form, empty for none. Its rules are the form's schema's. */
defineProps<{ name: string; label: string; min?: number; max?: number }>();
</script>
