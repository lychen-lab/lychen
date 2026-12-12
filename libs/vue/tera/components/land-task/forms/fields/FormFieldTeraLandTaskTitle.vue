<template>
  <FormField
    v-slot="{ field }"
    name="title"
    :validators="{ onChange: fieldSchema }"
  >
    <FormItem>
      <FormLabel>{{ t('property.title.label') }}</FormLabel>
      <FormControl>
        <Input
          type="text"
          :placeholder="t('property.title.placeholder')"
          :name="field.name"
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
import { useLandTaskLabels } from '@lychen/vue-tera/composables/use-land-task-labels/useLandTaskLabels';
import * as z from 'zod';

const { t } = useLandTaskLabels();

const fieldSchema = z.string().min(2).max(250);
</script>
