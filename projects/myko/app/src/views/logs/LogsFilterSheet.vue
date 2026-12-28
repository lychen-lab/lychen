<template>
  <Sheet>
    <SheetTrigger as-child>
      <Button
        variant="outline"
        :label="activeCount > 0 ? t('filters_count', { count: activeCount }) : t('filters')"
      />
    </SheetTrigger>
    <SheetContent
      side="bottom"
      class="flex max-h-dvh flex-col gap-4 overflow-y-auto rounded-t-2xl bg-surface"
    >
      <template #header>
        <SheetTitle>{{ t('filters_title') }}</SheetTitle>
      </template>
      <SheetDescription class="sr-only">{{ t('filters_description') }}</SheetDescription>

      <div
        v-for="field in fields"
        :key="field.key"
        class="flex flex-col gap-1.5"
      >
        <Label :for="`logs-filter-${field.key}`">{{ field.label }}</Label>
        <Select
          :model-value="filters[field.key] ?? ALL"
          @update:model-value="(value) => change(field.key, String(value))"
        >
          <SelectTrigger
            :id="`logs-filter-${field.key}`"
            class="w-full"
          >
            <SelectValue />
          </SelectTrigger>
          <SelectContent>
            <SelectItem :value="ALL">{{ t('all') }}</SelectItem>
            <SelectItem
              v-for="option in field.options"
              :key="option.value"
              :value="option.value"
            >
              {{ option.label }}
            </SelectItem>
          </SelectContent>
        </Select>
      </div>

      <div class="flex gap-2">
        <Button
          variant="outline"
          class="flex-1"
          :label="t('reset')"
          @click="emit('reset')"
        />
        <SheetClose as-child>
          <Button
            class="flex-1"
            :label="t('done')"
          />
        </SheetClose>
      </div>
    </SheetContent>
  </Sheet>
</template>

<script lang="ts" setup>
import { computed } from 'vue';

import { MUSHROOM_LOG_STATE } from '@lychen/vue-business-myko-core/mushroom-log/immutable/mushroomLogState';
import { Button } from '@lychen/vue-components-core/button';
import { Label } from '@lychen/vue-components-core/label';
import {
  Select,
  SelectContent,
  SelectItem,
  SelectTrigger,
  SelectValue,
} from '@lychen/vue-components-core/select';
import {
  Sheet,
  SheetClose,
  SheetContent,
  SheetDescription,
  SheetTitle,
  SheetTrigger,
} from '@lychen/vue-components-core/sheet';
import { useI18nExtended } from '@lychen/vue-i18n/composables/useI18nExtended';
import { useMushroomLabels } from '@lychen/vue-business-myko-core/mushroom-log/i18n/useMushroomLabels';

import { SHEET_FILTER_KEYS, type LogFilters } from './filters';
import { MESSAGES, TRANSLATION_KEY } from './i18n';

interface Option {
  value: string;
  label: string;
}

/**
 * The filters of the list of logs, in a sheet that rises from the bottom. It edits nothing: it
 * says which filter changed (`change`, `undefined` for "all") and the screen puts it in the URL.
 */
const props = defineProps<{
  filters: LogFilters;
  zones: Option[];
  woodSpecies: Option[];
  fungusSpecies: Option[];
}>();

const emit = defineEmits<{
  change: [key: (typeof SHEET_FILTER_KEYS)[number], value: string | undefined];
  reset: [];
}>();

const { t } = useI18nExtended({ messages: MESSAGES, rootKey: TRANSLATION_KEY, prefixed: true });
const { mushroomLogStateLabel } = useMushroomLabels();

// How many of the sheet's filters are set.
const activeCount = computed(
  () => SHEET_FILTER_KEYS.filter((key) => props.filters[key] !== undefined).length,
);

// A select has no empty item: "all" stands for it.
const ALL = 'all';

const fields = computed(
  () =>
    [
      { key: 'zone', label: t('zone'), options: props.zones },
      {
        key: 'state',
        label: t('state'),
        options: Object.values(MUSHROOM_LOG_STATE).map((state) => ({
          value: state,
          label: mushroomLogStateLabel(state),
        })),
      },
      { key: 'woodSpecies', label: t('wood_species'), options: props.woodSpecies },
      {
        key: 'inoculation.strain.fungusSpecies',
        label: t('fungus_species'),
        options: props.fungusSpecies,
      },
    ] as const,
);

function change(key: (typeof SHEET_FILTER_KEYS)[number], value: string) {
  emit('change', key, value === ALL ? undefined : value);
}
</script>
