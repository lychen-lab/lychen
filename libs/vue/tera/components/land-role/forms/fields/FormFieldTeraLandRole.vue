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
                  :key="item['@id']"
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
                  class="h-auto w-full min-w-[200px] border-none bg-transparent p-0 shadow-none focus-visible:ring-0"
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
              :key="landRole.value['@id']"
              :value="landRole.value"
              @select.prevent="handleSelect(field, landRole.value)"
            >
              {{ landRole.label }}

              <ComboboxItemIndicator>
                <IconCheck class="ml-auto h-4 w-4" />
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
import type {
  LandJsonld,
  LandRoleJsonld,
} from '@lychen/typescript-tera-api-sdk/generated/tera-api';
import IconCheck from '@lychen/vue-icons/IconCheck.vue';

// Land roles reach this field from several API projections (land_role / land_member /
// land_member_invitation collections). The field only needs `@id` (selection key) and `name`
// (label), so model the minimal shape all projections satisfy. Same convention as
// CardTeraLandMemberInvitation's `landRoles` prop. The form holds them as its `landRoles` value.
type LandRoleOption = Pick<LandRoleJsonld, '@id' | 'name'>;

const props = defineProps<{
  land: LandJsonld;
}>();

const fieldSchema = z.array(z.object({ '@id': z.string() })).min(1, {
  message: 'Please select at least one land role.',
});

const landUlid = computed(() => props.land?.ulid);

const { api } = useTeraApi();

const { data: landRoles } = useQuery({
  queryKey: ['landRoles', landUlid],
  queryFn: async () => {
    if (!landUlid.value) {
      throw new Error('missing.ulid');
    }
    const response = await api.apiLandRolesGetCollection({
      query: {
        land: landUlid.value,
      },
    });
    return response.data;
  },
  enabled: !!landUlid.value,
});

const landRoleOptions = computed(() =>
  (landRoles.value?.member || []).map((landRole) => ({
    label: landRole.name,
    value: landRole,
  })),
);
const searchTerm = ref('');
const open = ref(false);
const { contains } = useFilter({ sensitivity: 'base' });

function selectedRoles(field: AnyFieldApi): LandRoleOption[] {
  return field.state.value ?? [];
}

// The roles not chosen yet that match the search.
function filteredOptions(selected: LandRoleOption[]) {
  const options = landRoleOptions.value.filter(
    (i) => !selected.some((m) => m['@id'] === i.value['@id']),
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
