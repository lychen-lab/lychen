<template>
  <FormField
    v-slot="{ field }"
    :name="name"
  >
    <FormItem>
      <FormLabel>{{ label }}</FormLabel>
      <FormControl>
        <textarea
          rows="3"
          :class="TEXTAREA_CLASS"
          :value="field.state.value"
          @input="field.handleChange(($event.target as HTMLTextAreaElement).value)"
          @blur="field.handleBlur"
        />
      </FormControl>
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
import { PRESETS } from '@lychen/vue-components-core/utils/Preset';

/** A field of a form that holds several lines (components-core has no textarea). */
defineProps<{ name: string; label: string }>();

// The look of `Input`, for several lines.
const TEXTAREA_CLASS = [
  'flex min-h-24 w-full px-3 py-2 text-sm placeholder:text-on-surface/40',
  PRESETS.FocusOutline,
  PRESETS.InputField,
];
</script>
