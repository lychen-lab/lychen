<template>
  <FormField
    v-slot="{ field }"
    :name="name"
  >
    <FormItem>
      <FormLabel>{{ label }}</FormLabel>
      <Select
        :model-value="field.state.value"
        @update:model-value="field.handleChange"
      >
        <FormControl>
          <SelectTrigger class="w-full">
            <SelectValue :placeholder="placeholder" />
          </SelectTrigger>
        </FormControl>
        <SelectContent>
          <SelectItem
            v-for="option in options"
            :key="option.value ?? ''"
            :value="option.value"
          >
            {{ option.label }}
          </SelectItem>
        </SelectContent>
      </Select>
      <FormDescription v-if="description">{{ description }}</FormDescription>
      <FormMessage />
    </FormItem>
  </FormField>
</template>

<script lang="ts" setup>
import {
  FormControl,
  FormDescription,
  FormField,
  FormItem,
  FormLabel,
  FormMessage,
} from '@lychen/vue-components-core/form';
import {
  Select,
  SelectContent,
  SelectItem,
  SelectTrigger,
  SelectValue,
} from '@lychen/vue-components-core/select';

/**
 * A list of choices of a form, held by their uuid. An option of value `null` stands for "none", as a
 * select takes no empty value. Its rules are the form's schema's.
 */
defineProps<{
  name: string;
  label: string;
  placeholder: string;
  options: { value: string | null; label: string }[];
  /** A word under the field, such as "no zone yet". */
  description?: string;
}>();
</script>
