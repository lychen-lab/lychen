<template>
  <FormField
    v-slot="{ field }"
    :name="name"
  >
    <FormItem>
      <FormLabel>{{ label }}</FormLabel>
      <FormControl>
        <Input
          autocomplete="off"
          v-bind="$attrs"
          :name="name"
          :model-value="field.state.value"
          @update:model-value="field.handleChange"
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
import { Input } from '@lychen/vue-components-core/input';

/**
 * A text field of a form (`type="date"` and the other attributes go to the input). Its rules are
 * the form's schema's.
 */
defineOptions({ inheritAttrs: false });

defineProps<{ name: string; label: string }>();
</script>
