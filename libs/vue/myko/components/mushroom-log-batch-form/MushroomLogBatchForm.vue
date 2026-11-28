<template>
  <form
    class="flex flex-col gap-4"
    novalidate
    @submit.prevent="onSubmit"
  >
    <FormFieldText
      name="prefix"
      :label="t('prefix_label')"
      :placeholder="t('prefix_placeholder')"
      autocapitalize="characters"
    />
    <div class="grid grid-cols-3 gap-3">
      <FormFieldNumber
        name="startNumber"
        :label="t('start_label')"
        :min="BOUNDS.startNumber.min"
      />
      <FormFieldNumber
        name="count"
        :label="t('count_label')"
        :min="BOUNDS.count.min"
        :max="BOUNDS.count.max"
      />
      <FormFieldNumber
        name="digits"
        :label="t('digits_label')"
        :min="BOUNDS.digits.min"
        :max="BOUNDS.digits.max"
      />
    </div>

    <!-- What the creation will make, from the same function that makes it. -->
    <p
      class="rounded-md bg-surface-container px-3 py-2 text-sm"
      aria-live="polite"
    >
      <template v-if="labels.length > 0">
        <span class="font-medium">{{ labels[0] }}</span>
        <template v-if="labels.length > 1">
          <span aria-hidden="true"> → </span>
          <span class="sr-only">{{ t('preview_to') }}</span>
          <span class="font-medium">{{ labels.at(-1) }}</span>
        </template>
        <span class="text-on-surface/70">
          · {{ t('preview_count', { count: labels.length }, labels.length) }}
        </span>
      </template>
      <span
        v-else
        class="text-on-surface/70"
      >
        {{ t('preview_empty') }}
      </span>
    </p>

    <FormFieldSelect
      name="zone"
      :label="t('zone_label')"
      :placeholder="t('zone_placeholder')"
      :options="zones.map((zone) => ({ value: zone.id, label: zone.name }))"
      :description="zones.length === 0 ? t('zone_none') : undefined"
    />
    <FormFieldSelect
      name="woodSpecies"
      :label="t('wood_label')"
      :placeholder="t('wood_none')"
      :options="woodSpeciesOptions"
    />

    <div class="flex items-center justify-between gap-3">
      <Label :for="inoculateId">{{ t('inoculate_label') }}</Label>
      <Switch
        :id="inoculateId"
        :model-value="values.inoculation !== undefined"
        @update:model-value="onInoculateChange"
      />
    </div>

    <InoculationFields
      v-if="values.inoculation !== undefined"
      :strains="strains"
      name-prefix="inoculation."
    />

    <p
      v-if="errorMessage"
      role="alert"
      class="text-sm text-negative"
    >
      {{ errorMessage }}
    </p>

    <Button
      type="submit"
      class="w-full"
      :label="
        labels.length > 0 ? t('submit_count', { count: labels.length }, labels.length) : t('submit')
      "
      :loading="submitting"
    />
  </form>
</template>

<script lang="ts" setup>
import { useForm } from 'vee-validate';
import { computed, useId } from 'vue';

import type { MushroomLogBatchInput } from '@lychen/typescript-front-model-business/mushroom/MushroomLogBatchInput';
import {
  MUSHROOM_LOG_BATCH_NUMBERING_BOUNDS as BOUNDS,
  mushroomLogBatchLabels,
} from '@lychen/typescript-front-model-business/mushroom/MushroomLogBatchLabels';
import type { Strain } from '@lychen/typescript-front-model-business/mushroom/Strain';
import type { WoodSpecies } from '@lychen/typescript-front-model-business/mushroom/WoodSpecies';
import type { Zone } from '@lychen/typescript-front-model-business/mushroom/Zone';
import type { WithRequired } from '@lychen/typescript-front-model-business/WithRequired';
import { Button } from '@lychen/vue-components-core/button';
import { Label } from '@lychen/vue-components-core/label';
import { Switch } from '@lychen/vue-components-core/switch';
import { useI18nExtended } from '@lychen/vue-i18n/composables/useI18nExtended';

import { toFormSchema } from '../form-field/fieldSchemas';
import { useSpeciesLabels } from '../../composables/use-species-labels/useSpeciesLabels';
import FormFieldNumber from '../form-field/FormFieldNumber.vue';
import FormFieldSelect from '../form-field/FormFieldSelect.vue';
import FormFieldText from '../form-field/FormFieldText.vue';
import InoculationFields from '../mushroom-log-inoculation-form/InoculationFields.vue';
import {
  TRANSLATION_KEY as INOCULATION_TRANSLATION_KEY,
  messages as inoculationMessages,
} from '../mushroom-log-inoculation-form/i18n';
import {
  inoculationFormInitialValues,
  inoculationFormSchema,
} from '../mushroom-log-inoculation-form/inoculationFormSchema';
import { TRANSLATION_KEY, messages } from './i18n';
import { mushroomLogBatchFormSchema } from './mushroomLogBatchFormSchema';

/**
 * The form to create logs in a series ("créer B-001 à B-040 dans la zone Sous-bois"): the numbering
 * of the labels, with the labels it will make shown as it is typed; the zone, required; the wood
 * species and an inoculation for the whole series, optional. It emits the `MushroomLogBatchInput`:
 * the screen owns the requests (`submitting`, `errorMessage`) and calls `reset()` once the series
 * is created. `initialValues` carry the prefix and the first number the screen suggests, and the
 * zone last used.
 */
const props = defineProps<{
  zones: WithRequired<Zone, 'id' | 'name'>[];
  woodSpecies: WithRequired<WoodSpecies, 'id'>[];
  strains: WithRequired<Strain, 'id' | 'name'>[];
  initialValues?: Partial<
    Pick<MushroomLogBatchInput, 'prefix' | 'startNumber' | 'digits' | 'zone' | 'woodSpecies'>
  >;
  /** A strain already chosen when the inoculation is turned on, by its id. */
  initialStrainId?: string;
  /** The requests are running: the button waits. */
  submitting?: boolean;
  /** What the API answered when it refused, already worded for the person. */
  errorMessage?: string;
}>();

const emit = defineEmits<{ submit: [input: MushroomLogBatchInput] }>();

const { t } = useI18nExtended({ messages, rootKey: TRANSLATION_KEY, prefixed: true });
const { t: inoculationT } = useI18nExtended({
  messages: inoculationMessages,
  rootKey: INOCULATION_TRANSLATION_KEY,
  prefixed: true,
});
const { woodSpeciesLabel } = useSpeciesLabels();

const inoculateId = useId();

function startValues() {
  const initial = props.initialValues;

  return {
    prefix: initial?.prefix ?? '',
    startNumber: initial?.startNumber ?? 1,
    count: undefined,
    // `B-001`: enough for a thousand logs.
    digits: initial?.digits ?? 3,
    zone: initial?.zone?.id ?? '',
    woodSpecies: initial?.woodSpecies?.id ?? null,
    inoculation: undefined,
  };
}

const { values, handleSubmit, resetForm, setFieldValue } = useForm({
  validationSchema: toFormSchema(
    mushroomLogBatchFormSchema(t, inoculationFormSchema(inoculationT)),
  ),
  initialValues: startValues(),
});

// Empty until the numbering is complete and within its bounds: the preview waits for a count.
const labels = computed(() => {
  const { prefix, startNumber, count, digits } = values;

  return startNumber === undefined || count === undefined || digits === undefined
    ? []
    : mushroomLogBatchLabels({ prefix: prefix ?? '', startNumber, count, digits });
});

// "None" first, then the species by their name in the current language, alphabetically.
const woodSpeciesOptions = computed(() => [
  { value: null, label: t('wood_none') },
  ...props.woodSpecies
    .map((species) => ({ value: species.id, label: woodSpeciesLabel(species) }))
    .sort((first, second) => first.label.localeCompare(second.label)),
]);

// Most batches are not inoculated yet: the inoculation is only there while the switch is on.
function onInoculateChange(on: boolean): void {
  setFieldValue(
    'inoculation',
    on ? inoculationFormInitialValues(props.initialStrainId) : undefined,
  );
}

const onSubmit = handleSubmit((input) => emit('submit', input));

defineExpose({ reset: () => resetForm({ values: startValues() }) });
</script>
