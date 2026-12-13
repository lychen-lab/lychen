<template>
  <FormField
    v-slot="{ field }"
    name="permissions"
    :validators="{ onChange: fieldSchema }"
  >
    <FormItem class="flex flex-col">
      <FormLabel>{{ tLandRole('property.permissions.label') }}</FormLabel>
      <Combobox by="label">
        <FormControl class="w-full">
          <ComboboxAnchor>
            <TagsInput
              :model-value="selectedPermissions(field)"
              class="gap-2 px-2"
              @update:model-value="field.handleChange"
            >
              <div class="flex flex-wrap items-center gap-2">
                <TagsInputItem
                  v-for="item in selectedPermissions(field)"
                  :key="item"
                  :value="item"
                >
                  <TagsInputItemText class="px-2">
                    {{ t(item) }}
                  </TagsInputItemText>
                  <TagsInputItemDelete @delete="deletePermission(field, item)" />
                </TagsInputItem>
              </div>

              <ComboboxInput
                v-model="searchTerm"
                as-child
              >
                <TagsInputInput
                  placeholder="Permissions..."
                  class="h-auto w-full min-w-50 border-none bg-transparent p-0 shadow-none focus-visible:ring-0"
                  @keydown.enter.prevent
                />
              </ComboboxInput>
              <Button
                size="xs"
                @click.stop.prevent="addAllOptions(field)"
              >
                <template #icon> <IconShieldCheck /> </template
              ></Button>
            </TagsInput>
          </ComboboxAnchor>
        </FormControl>

        <ComboboxList>
          <ComboboxEmpty> Nothing found. </ComboboxEmpty>

          <ComboboxGroup>
            <ComboboxItem
              v-for="permission in filteredPermissions(selectedPermissions(field))"
              :key="permission.value"
              :value="permission.value"
              @select.prevent="handlePermissionSelect(field, permission.value)"
            >
              {{ permission.label }}

              <ComboboxItemIndicator>
                <IconCheck class="ml-auto size-4" />
              </ComboboxItemIndicator>
            </ComboboxItem>
          </ComboboxGroup>
        </ComboboxList>
      </Combobox>

      <FormDescription> Select permissions for this role. </FormDescription>
      <FormMessage />
    </FormItem>
  </FormField>
</template>

<script setup lang="ts">
import {
  Combobox,
  ComboboxAnchor,
  ComboboxEmpty,
  ComboboxGroup,
  ComboboxInput,
  ComboboxItem,
  ComboboxItemIndicator,
  ComboboxList,
} from '@lychen/vue-components-core/combobox';

import {
  FormControl,
  FormDescription,
  FormField,
  FormItem,
  FormLabel,
  FormMessage,
} from '@lychen/vue-components-core/form';
import type { AnyFieldApi } from '@tanstack/vue-form';
import { useFilter } from 'reka-ui';

import { ref, onMounted } from 'vue';
import * as z from 'zod';
import {
  TagsInputItem,
  TagsInputItemDelete,
  TagsInput,
  TagsInputInput,
} from '@lychen/vue-components-core/tags-input';
import { usePermissionLabels } from '@lychen/vue-tera/composables/use-permission-labels/usePermissionLabels';
import { useLandRoleLabels } from '@lychen/vue-tera/composables/use-land-role-labels/useLandRoleLabels';
import Button from '@lychen/vue-components-core/button/Button.vue';

import { LAND_MEMBER_PERMISSION } from '@lychen/typescript-front-model-business/land/LandMemberPermission';
import IconCheck from '@lychen/vue-icons/IconCheck.vue';
import IconShieldCheck from '@lychen/vue-icons/IconShieldCheck.vue';

const { t } = usePermissionLabels();
const { t: tLandRole } = useLandRoleLabels();
const allPermissions = Object.values(LAND_MEMBER_PERMISSION);

const permissionOptions = ref<{ label: string; value: string }[]>([]);

onMounted(async () => {
  permissionOptions.value = await Promise.all(
    allPermissions.map(async (permission) => ({
      value: permission,
      label: await t(permission),
    })),
  );
});

const fieldSchema = z
  .array(z.nativeEnum(LAND_MEMBER_PERMISSION))
  .min(1, 'Please select at least one permission.');

const searchTerm = ref('');

const { contains } = useFilter({ sensitivity: 'base' });

// The form holds the chosen permissions as its `permissions` value.
function selectedPermissions(field: AnyFieldApi): string[] {
  return field.state.value ?? [];
}

// The permissions not chosen yet that match the search.
function filteredPermissions(selected: string[]) {
  return permissionOptions.value.filter(
    (option) =>
      !selected.includes(option.value) &&
      (!searchTerm.value || contains(option.label, searchTerm.value)),
  );
}

function handlePermissionSelect(field: AnyFieldApi, value: string) {
  const selected = selectedPermissions(field);
  if (!selected.includes(value)) {
    field.handleChange([...selected, value]);
  }
  searchTerm.value = ''; // Clear search term after selection
}

function addAllOptions(field: AnyFieldApi) {
  field.handleChange(permissionOptions.value.map((item) => item.value));
}

function deletePermission(field: AnyFieldApi, permission: string) {
  field.handleChange(selectedPermissions(field).filter((p) => p !== permission));
}
</script>
