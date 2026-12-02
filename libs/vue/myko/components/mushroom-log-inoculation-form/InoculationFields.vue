<template>
  <FormFieldSelect
    :name="`${namePrefix}strain`"
    :label="t('strain_label')"
    :placeholder="t('strain_placeholder')"
    :options="strains.map((strain) => ({ value: strain.id, label: strainLabel(strain) }))"
    :description="strains.length === 0 ? t('strain_none') : undefined"
  />

  <FormField
    v-slot="{ field }"
    :name="`${namePrefix}method`"
  >
    <FormItem>
      <FormLabel>{{ t('method_label') }}</FormLabel>
      <FormControl>
        <ToggleGroup
          type="single"
          variant="outline"
          class="flex-wrap justify-start gap-2"
          :aria-label="t('method_label')"
          :model-value="field.state.value"
          @update:model-value="(method) => method && field.handleChange(method)"
        >
          <ToggleGroupItem
            v-for="method in METHODS"
            :key="method"
            :value="method"
            class="min-h-11"
          >
            {{ inoculationMethodLabel(method) }}
          </ToggleGroupItem>
        </ToggleGroup>
      </FormControl>
    </FormItem>
  </FormField>

  <FormFieldText
    :name="`${namePrefix}inoculatedAt`"
    type="date"
    :label="t('day_label')"
    :max="toDayInputValue(new Date())"
  />
  <FormFieldNumber
    :name="`${namePrefix}quantity`"
    :label="t('quantity_label')"
  />
  <FormFieldText
    :name="`${namePrefix}notes`"
    :label="t('notes_label')"
  />
</template>

<script lang="ts" setup>
import {
  INOCULATION_METHOD,
  type InoculationMethod,
} from '@lychen/typescript-front-model-business/mushroom/Inoculation';
import type { Strain } from '@lychen/typescript-front-model-business/mushroom/Strain';
import type { WithRequired } from '@lychen/typescript-front-model-business/WithRequired';
import { toDayInputValue } from '@lychen/typescript-myko/form/dayInput';
import { FormControl, FormField, FormItem, FormLabel } from '@lychen/vue-components-core/form';
import { ToggleGroup, ToggleGroupItem } from '@lychen/vue-components-core/toggle-group';
import { useI18nExtended } from '@lychen/vue-i18n/composables/useI18nExtended';

import { useMushroomLabels } from '../../composables/use-mushroom-labels/useMushroomLabels';
import { useSpeciesLabels } from '../../composables/use-species-labels/useSpeciesLabels';
import FormFieldNumber from '../form-field/FormFieldNumber.vue';
import FormFieldSelect from '../form-field/FormFieldSelect.vue';
import FormFieldText from '../form-field/FormFieldText.vue';
import { TRANSLATION_KEY, messages } from './i18n';

type StrainOption = WithRequired<Strain, 'id' | 'name'>;

/**
 * The fields of an inoculation (`inoculationFormSchema`), in the form around them: the inoculation
 * form's, or the batch form's under `namePrefix="inoculation."`.
 */
withDefaults(defineProps<{ strains: StrainOption[]; namePrefix?: string }>(), {
  namePrefix: '',
});

// The usual method first.
const METHODS: InoculationMethod[] = [
  INOCULATION_METHOD.Dowels,
  INOCULATION_METHOD.Sawdust,
  INOCULATION_METHOD.Other,
];

const { t } = useI18nExtended({ messages, rootKey: TRANSLATION_KEY, prefixed: true });
const { inoculationMethodLabel } = useMushroomLabels();
const { fungusSpeciesLabel } = useSpeciesLabels();

/** `M3782 · Shiitake`: the name, then the species when the catalogue gives it. */
function strainLabel(strain: StrainOption): string {
  const species = fungusSpeciesLabel(strain.fungusSpecies);

  return species === '' ? strain.name : `${strain.name} · ${species}`;
}
</script>
