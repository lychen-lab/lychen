<template>
  <FormField
    v-slot="{ field }"
    name="landRoles"
    :validators="{ onChange: fieldSchema }"
  >
    <FormItem class="flex flex-col">
      <FormLabel>Rôles</FormLabel>
      <Combobox
        v-model:open="open"
        by="label"
      >
        <FormControl class="w-full">
          <ComboboxAnchor>
            <TagsInput
              :model-value="field.state.value"
              class="gap-2 px-2"
              @update:model-value="field.handleChange"
            >
              <div class="flex flex-wrap items-center gap-2">
                <TagsInputItem
                  v-for="item in selectedRoles(field)"
                  :key="item.uuid"
                  :value="item"
                >
                  <TagsInputItemText class="px-2">
                    {{ item.name }}
                  </TagsInputItemText>
                  <TagsInputItemDelete />
                </TagsInputItem>
              </div>

              <ComboboxInput
                v-model="searchTerm"
                as-child
              >
                <TagsInputInput
                  placeholder="Rechercher un rôle..."
                  class="h-auto w-full min-w-50 border-none bg-transparent p-0 shadow-none focus-visible:ring-0"
                  @keydown.enter.prevent
                />
              </ComboboxInput>
            </TagsInput>
          </ComboboxAnchor>
        </FormControl>

        <ComboboxList>
          <ComboboxEmpty> Aucuns rôle trouvé </ComboboxEmpty>

          <ComboboxGroup>
            <ComboboxItem
              v-for="landRole in filteredOptions(selectedRoles(field))"
              :key="landRole.value.uuid"
              :value="landRole.value"
              @select.prevent="handleSelect(field, landRole.value)"
            >
              {{ landRole.label }}

              <ComboboxItemIndicator>
                <IconCheck class="ml-auto size-4" />
              </ComboboxItemIndicator>
            </ComboboxItem>
          </ComboboxGroup>
        </ComboboxList>
      </Combobox>

      <FormDescription> Select roles for this user. </FormDescription>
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
import { computed, ref } from 'vue';

import { useQuery } from '@tanstack/vue-query';
import { useTeraApi } from '@lychen/vue-tera-api/client/useTeraApi';
import { z } from 'zod';
import {
  TagsInputItem,
  TagsInputItemDelete,
  TagsInput,
  TagsInputInput,
} from '@lychen/vue-components-core/tags-input';
import type { Land } from '@lychen/typescript-front-model-business/land/Land';
import type { WithRequired } from '@lychen/typescript-front-model-business/WithRequired';
import IconCheck from '@lychen/vue-icons/IconCheck.vue';
import type { LandRoleOption } from '.';

const props = defineProps<{
  land: WithRequired<Land, 'id'>;
}>();

const fieldSchema = z.array(z.object({ uuid: z.string() })).min(1, {
  message: 'Please select at least one land role.',
});

const landUuid = computed(() => props.land?.id);

const { api } = useTeraApi();

const { data: landRoles } = useQuery({
  queryKey: ['landRoles', landUuid],
  queryFn: async () => {
    if (!landUuid.value) {
      throw new Error('missing.uuid');
    }
    const response = await api.apiLandRolesGetCollection({
      query: {
        land: landUuid.value,
      },
    });
    return response.data;
  },
  enabled: !!landUuid.value,
});

const landRoleOptions = computed(() =>
  (landRoles.value?.member || []).flatMap((landRole) =>
    landRole.uuid
      ? [{ label: landRole.name ?? '', value: { uuid: landRole.uuid, name: landRole.name } }]
      : [],
  ),
);
const searchTerm = ref('');
const open = ref(false);
const { contains } = useFilter({ sensitivity: 'base' });

// The form holds the chosen roles as its `landRoles` value: their uuids are what it sends, their
// names what this field shows. An update form's defaults are the member's or invitation's own
// roles (toLandRoleOptions), the options the land's roles.
function selectedRoles(field: AnyFieldApi): LandRoleOption[] {
  return field.state.value ?? [];
}

// The roles not chosen yet that match the search.
function filteredOptions(selected: LandRoleOption[]) {
  const options = landRoleOptions.value.filter(
    (i) => !selected.some((m) => m.uuid === i.value.uuid),
  );
  return searchTerm.value
    ? options.filter((option) => contains(option.label, searchTerm.value))
    : options;
}

function handleSelect(field: AnyFieldApi, value: LandRoleOption) {
  searchTerm.value = '';

  const selected = [...selectedRoles(field), value];
  field.handleChange(selected);

  if (filteredOptions(selected).length === 0) {
    open.value = false;
  }
}
</script>
