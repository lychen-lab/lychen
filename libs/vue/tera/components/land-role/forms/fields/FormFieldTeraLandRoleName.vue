<template>
  <FormField
    v-slot="{ field }"
    name="name"
    :validators="{ onChange: fieldSchema }"
  >
    <FormItem>
      <FormLabel>{{ t('property.name.label') }}</FormLabel>
      <FormControl>
        <Input
          type="text"
          :placeholder="t('property.name.placeholder')"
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
import { useLandRoleLabels } from '@lychen/vue-tera/composables/use-land-role-labels/useLandRoleLabels';
import * as z from 'zod';

const { t } = useLandRoleLabels();

const fieldSchema = z.string().min(2).max(40);
</script>
