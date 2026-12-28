<template>
  <Form
    :form="form"
    class="flex flex-col gap-4"
  >
    <FormField
      v-slot="{ field }"
      name="title"
    >
      <FormItem>
        <FormLabel>{{ t('title_label') }}</FormLabel>
        <FormControl>
          <Input
            autocomplete="off"
            name="title"
            :model-value="field.state.value"
            @update:model-value="field.handleChange"
            @blur="field.handleBlur"
          />
        </FormControl>
        <FormMessage />
      </FormItem>
    </FormField>

    <FormField
      v-slot="{ field }"
      name="description"
    >
      <FormItem>
        <FormLabel>{{ t('description_label') }}</FormLabel>
        <FormControl>
          <textarea
            rows="5"
            name="description"
            :class="TEXTAREA_CLASS"
            :value="field.state.value"
            @input="field.handleChange(($event.target as HTMLTextAreaElement).value)"
            @blur="field.handleBlur"
          />
        </FormControl>
        <FormMessage />
      </FormItem>
    </FormField>

    <div class="grid grid-cols-2 gap-4">
      <FormField
        v-for="name in NUMBER_FIELDS"
        :key="name"
        v-slot="{ field }"
        :name="name"
      >
        <FormItem>
          <FormLabel>{{ t(NUMBER_LABELS[name]) }}</FormLabel>
          <NumberField
            :model-value="field.state.value"
            :locale="locale"
            :format-options="{ useGrouping: false }"
            disable-wheel-change
            @update:model-value="field.handleChange"
          >
            <NumberFieldContent>
              <FormControl>
                <NumberFieldInput
                  :name="name"
                  @blur="field.handleBlur"
                />
              </FormControl>
            </NumberFieldContent>
          </NumberField>
          <FormMessage />
        </FormItem>
      </FormField>
    </div>

    <FormField
      v-slot="{ field }"
      name="city"
    >
      <FormItem>
        <FormLabel>{{ t('city_label') }}</FormLabel>
        <FormControl>
          <Input
            autocomplete="address-level2"
            name="city"
            :model-value="field.state.value"
            @update:model-value="field.handleChange"
            @blur="field.handleBlur"
          />
        </FormControl>
        <FormMessage />
      </FormItem>
    </FormField>

    <fieldset class="flex flex-col gap-4 rounded-2xl border border-on-surface/10 p-4">
      <legend class="px-1 text-sm font-medium">{{ t('details_legend') }}</legend>
      <p class="-mt-2 text-xs text-on-surface/60">{{ t('details_hint') }}</p>

      <FormField
        v-slot="{ field }"
        name="postalCode"
      >
        <FormItem>
          <FormLabel>{{ t('postal_code_label') }}</FormLabel>
          <FormControl>
            <Input
              autocomplete="postal-code"
              inputmode="numeric"
              name="postalCode"
              :model-value="field.state.value"
              @update:model-value="field.handleChange"
              @blur="field.handleBlur"
            />
          </FormControl>
          <FormMessage />
        </FormItem>
      </FormField>

      <div class="grid grid-cols-2 gap-4">
        <FormField
          v-for="name in SELECT_FIELDS"
          :key="name"
          v-slot="{ field }"
          :name="name"
        >
          <FormItem>
            <FormLabel>{{ t(SELECT_LABELS[name]) }}</FormLabel>
            <FormControl>
              <select
                :name="name"
                :class="SELECT_CLASS"
                :value="field.state.value ?? UNSPECIFIED"
                @change="field.handleChange(($event.target as HTMLSelectElement).value)"
                @blur="field.handleBlur"
              >
                <option :value="UNSPECIFIED">{{ t('unspecified') }}</option>
                <option
                  v-for="option in selectOptions[name]"
                  :key="option.value"
                  :value="option.value"
                >
                  {{ option.label }}
                </option>
              </select>
            </FormControl>
            <FormMessage />
          </FormItem>
        </FormField>
      </div>

      <FormField
        v-slot="{ field }"
        name="rules"
      >
        <FormItem>
          <FormLabel>{{ t('rules_label') }}</FormLabel>
          <FormControl>
            <textarea
              rows="4"
              name="rules"
              :class="TEXTAREA_CLASS"
              :value="field.state.value"
              :aria-description="t('rules_hint')"
              @input="field.handleChange(($event.target as HTMLTextAreaElement).value)"
              @blur="field.handleBlur"
            />
          </FormControl>
          <p class="text-xs text-on-surface/60">{{ t('rules_hint') }}</p>
          <FormMessage />
        </FormItem>
      </FormField>

      <div class="grid grid-cols-2 gap-4">
        <FormField
          v-for="name in DATE_FIELDS"
          :key="name"
          v-slot="{ field }"
          :name="name"
        >
          <FormItem>
            <FormLabel>{{ t(DATE_LABELS[name]) }}</FormLabel>
            <FormControl>
              <input
                type="date"
                :name="name"
                :class="SELECT_CLASS"
                :value="field.state.value"
                @input="field.handleChange(($event.target as HTMLInputElement).value)"
                @blur="field.handleBlur"
              />
            </FormControl>
            <FormMessage />
          </FormItem>
        </FormField>
      </div>
    </fieldset>

    <FormField
      v-slot="{ field }"
      name="activities"
    >
      <FormItem>
        <fieldset class="flex flex-col gap-2">
          <legend class="mb-2 text-sm font-medium">{{ t('activities_label') }}</legend>
          <p
            v-if="activitiesLoading"
            class="text-sm text-on-surface/60"
          >
            {{ t('activities_loading') }}
          </p>
          <label
            v-for="activity in activityChoices"
            :key="activity.code"
            class="flex items-center gap-2 text-sm"
          >
            <Checkbox
              :model-value="isChosen(field.state.value, activity.code)"
              :data-activity="activity.code"
              @update:model-value="
                (checked) => {
                  field.handleChange(toggle(field.state.value, activity.code, checked === true));
                  field.handleBlur();
                }
              "
            />
            {{ activity.label }}
          </label>
        </fieldset>
        <FormMessage />
      </FormItem>
    </FormField>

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
      :label="mode === 'edit' ? t('submit_edit') : t('submit_create')"
      :loading="submitting"
    />
  </Form>
</template>

<script lang="ts" setup>
import { useForm } from '@tanstack/vue-form';
import { computed, watch } from 'vue';
import { oneOf } from '@lychen/typescript-utils/transformers/oneOf';
import { Button } from '@lychen/vue-components-core/button';
import { Checkbox } from '@lychen/vue-components-core/checkbox';
import {
  Form,
  FormControl,
  FormField,
  FormItem,
  FormLabel,
  FormMessage,
} from '@lychen/vue-components-core/form';
import { Input } from '@lychen/vue-components-core/input';
import {
  NumberField,
  NumberFieldContent,
  NumberFieldInput,
} from '@lychen/vue-components-core/number-field';
import { PRESETS } from '@lychen/vue-components-core/utils/Preset';
import { useI18nExtended } from '@lychen/vue-i18n/composables/useI18nExtended';
import { useAreaProposalLabels } from '../i18n/useAreaProposalLabels';
import { AREA_TYPE } from '../immutable/areaType';
import { COMPENSATION } from '../immutable/compensation';
import { SOIL_TYPE } from '../immutable/soilType';
import { SUN_EXPOSURE } from '../immutable/sunExposure';
import { MESSAGES, TRANSLATION_KEY } from './i18n';
import {
  CHOICE,
  UNSPECIFIED,
  landProposalFormSchema,
  type LandProposalFormOutput,
  type LandProposalFormValues,
} from './landProposalFormSchema';

/**
 * The form to create or edit a proposal. It emits the body to send: the screen
 * owns the request (`submitting`, `errorMessage`) and gives what the API refused field by field
 * (`fieldErrors`, a 422's violations). To edit, give the proposal as `initialValues` and
 * `mode="edit"`. It knows no API: the activities to choose from, and their labels, are given.
 */
const props = defineProps<{
  /** The activities to choose from, each with its label in the person's language. */
  activityChoices: { code: string; label: string }[];
  /** The activities are still loading. */
  activitiesLoading?: boolean;
  /** `create` unless it says `edit`. */
  mode?: 'create' | 'edit';
  initialValues?: {
    title?: string | null;
    description?: string | null;
    surfaceTotal?: number | null;
    surfaceToShare?: number | null;
    city?: string | null;
    altitude?: number | null;
    activities?: string[] | null;
    postalCode?: string | null;
    areaType?: string | null;
    sunExposure?: string | null;
    soilType?: string | null;
    compensation?: string | null;
    waterAccess?: boolean | null;
    toolsAvailable?: boolean | null;
    storageAvailable?: boolean | null;
    accessibleForReducedMobility?: boolean | null;
    rules?: string[] | null;
    availableFrom?: string | null;
    availableUntil?: string | null;
  };
  /** A request is running: the button waits. */
  submitting?: boolean;
  /** What the API answered when it refused, already worded for the person. */
  errorMessage?: string;
  /** What the API refused, by field, already worded: each shows on its field until the next change. */
  fieldErrors?: Partial<Record<keyof LandProposalFormOutput, string>>;
}>();

const emit = defineEmits<{ submit: [body: LandProposalFormOutput] }>();

const { t, locale } = useI18nExtended({
  messages: MESSAGES,
  rootKey: TRANSLATION_KEY,
  prefixed: true,
});

const NUMBER_FIELDS = ['surfaceTotal', 'surfaceToShare', 'altitude'] as const;
const NUMBER_LABELS: Record<(typeof NUMBER_FIELDS)[number], string> = {
  surfaceTotal: 'surface_total_label',
  surfaceToShare: 'surface_to_share_label',
  altitude: 'altitude_label',
};

// The look of `Input`, for several lines (components-core has no textarea).
const TEXTAREA_CLASS = [
  'flex min-h-24 w-full px-3 py-2 text-sm placeholder:text-on-surface/40',
  PRESETS.FocusOutline,
  PRESETS.InputField,
];
// The same look for the native selects and date fields: the phone's own pickers, which a
// screen reader knows.
const SELECT_CLASS = ['flex h-10 w-full px-3 text-sm', PRESETS.FocusOutline, PRESETS.InputField];

const SELECT_FIELDS = [
  'areaType',
  'sunExposure',
  'soilType',
  'compensation',
  'waterAccess',
  'toolsAvailable',
  'storageAvailable',
  'accessibleForReducedMobility',
] as const;
type SelectField = (typeof SELECT_FIELDS)[number];
const SELECT_LABELS: Record<SelectField, string> = {
  areaType: 'area_type_label',
  sunExposure: 'sun_exposure_label',
  soilType: 'soil_type_label',
  compensation: 'compensation_label',
  waterAccess: 'water_access_label',
  toolsAvailable: 'tools_available_label',
  storageAvailable: 'storage_available_label',
  accessibleForReducedMobility: 'accessible_for_reduced_mobility_label',
};

const DATE_FIELDS = ['availableFrom', 'availableUntil'] as const;
const DATE_LABELS: Record<(typeof DATE_FIELDS)[number], string> = {
  availableFrom: 'available_from_label',
  availableUntil: 'available_until_label',
};

const { areaTypeLabel, sunExposureLabel, soilTypeLabel, compensationLabel } =
  useAreaProposalLabels();

function optionsOf<T extends string>(
  constants: Readonly<Record<string, T>>,
  label: (code: T) => string,
) {
  return Object.values(constants).map((value) => ({ value, label: label(value) }));
}

const selectOptions = computed<Record<SelectField, { value: string; label: string }[]>>(() => {
  const choices = [
    { value: CHOICE.Yes, label: t('yes') },
    { value: CHOICE.No, label: t('no') },
  ];
  return {
    areaType: optionsOf(AREA_TYPE, areaTypeLabel),
    sunExposure: optionsOf(SUN_EXPOSURE, sunExposureLabel),
    soilType: optionsOf(SOIL_TYPE, soilTypeLabel),
    compensation: optionsOf(COMPENSATION, compensationLabel),
    waterAccess: choices,
    toolsAvailable: choices,
    storageAvailable: choices,
    accessibleForReducedMobility: choices,
  };
});

/** A yes / no answer as its select shows it, not said when unknown. */
function toChoice(value: boolean | null | undefined): string {
  if (value == null) {
    return UNSPECIFIED;
  }
  return value ? CHOICE.Yes : CHOICE.No;
}

const schema = landProposalFormSchema(t);
const initial = props.initialValues;

const defaultValues: LandProposalFormValues = {
  title: initial?.title ?? '',
  description: initial?.description ?? '',
  surfaceTotal: initial?.surfaceTotal ?? undefined,
  surfaceToShare: initial?.surfaceToShare ?? undefined,
  city: initial?.city ?? '',
  altitude: initial?.altitude ?? undefined,
  activities: initial?.activities ?? [],
  postalCode: initial?.postalCode ?? '',
  areaType: oneOf(AREA_TYPE, initial?.areaType) ?? UNSPECIFIED,
  sunExposure: oneOf(SUN_EXPOSURE, initial?.sunExposure) ?? UNSPECIFIED,
  soilType: oneOf(SOIL_TYPE, initial?.soilType) ?? UNSPECIFIED,
  compensation: oneOf(COMPENSATION, initial?.compensation) ?? UNSPECIFIED,
  waterAccess: toChoice(initial?.waterAccess),
  toolsAvailable: toChoice(initial?.toolsAvailable),
  storageAvailable: toChoice(initial?.storageAvailable),
  accessibleForReducedMobility: toChoice(initial?.accessibleForReducedMobility),
  rules: (initial?.rules ?? []).join('\n'),
  availableFrom: initial?.availableFrom ?? '',
  availableUntil: initial?.availableUntil ?? '',
};

const form = useForm({
  defaultValues,
  validators: { onChange: schema },
  onSubmit: ({ value }) => emit('submit', schema.parse(value)),
});

function isChosen(codes: string[] | undefined, code: string): boolean {
  return codes?.includes(code) ?? false;
}

function toggle(codes: string[] | undefined, code: string, chosen: boolean): string[] {
  const others = (codes ?? []).filter((other) => other !== code);
  return chosen ? [...others, code] : others;
}

// What the API refused shows on its field, as the schema's own errors do, until the form's next
// check, on any change, clears them.
watch(
  () => props.fieldErrors,
  (errors = {}) => {
    for (const name of Object.keys(defaultValues) as (keyof typeof defaultValues)[]) {
      form.setFieldMeta(name, (meta) => ({
        ...meta,
        isTouched: meta.isTouched || errors[name] !== undefined,
        errorMap: { ...meta.errorMap, onServer: errors[name] },
        errorSourceMap: { ...meta.errorSourceMap, onServer: 'form' },
      }));
    }
  },
);
</script>
