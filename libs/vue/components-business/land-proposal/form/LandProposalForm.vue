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

    <FormField
      v-slot="{ field }"
      name="activityCodes"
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
            v-for="activity in activities"
            :key="activity.id"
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
            {{ activityLabel(activity.code) }}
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
import { watch } from 'vue';
import type { AreaActivity } from '@lychen/typescript-front-model-business/area/AreaActivity';
import type {
  AreaProposal,
  AreaProposalCreateInput,
} from '@lychen/typescript-front-model-business/area/AreaProposal';
import type { WithRequired } from '@lychen/typescript-front-model-business/WithRequired';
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
import { MESSAGES, TRANSLATION_KEY } from './i18n';
import { landProposalFormSchema, type LandProposalFormValues } from './landProposalFormSchema';

/**
 * The form to create or edit a proposal. It emits the `AreaProposalCreateInput` to send: the screen
 * owns the request (`submitting`, `errorMessage`) and gives what the API refused field by field
 * (`fieldErrors`, a 422's violations). To edit, give the proposal as `initialValues` and
 * `mode="edit"`. It knows no API: the activities to choose from are given.
 */
const props = defineProps<{
  activities: WithRequired<AreaActivity, 'id' | 'code'>[];
  /** The activities are still loading. */
  activitiesLoading?: boolean;
  /** `create` unless it says `edit`. */
  mode?: 'create' | 'edit';
  initialValues?: Pick<
    AreaProposal,
    | 'title'
    | 'description'
    | 'surfaceTotal'
    | 'surfaceToShare'
    | 'city'
    | 'altitude'
    | 'activityCodes'
  >;
  /** A request is running: the button waits. */
  submitting?: boolean;
  /** What the API answered when it refused, already worded for the person. */
  errorMessage?: string;
  /** What the API refused, by field, already worded: each shows on its field until the next change. */
  fieldErrors?: Partial<Record<keyof AreaProposalCreateInput, string>>;
}>();

const emit = defineEmits<{ submit: [input: AreaProposalCreateInput] }>();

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

const schema = landProposalFormSchema(t);
const initial = props.initialValues;

const defaultValues: LandProposalFormValues = {
  title: initial?.title ?? '',
  description: initial?.description ?? '',
  surfaceTotal: initial?.surfaceTotal,
  surfaceToShare: initial?.surfaceToShare,
  city: initial?.city ?? '',
  altitude: initial?.altitude,
  activityCodes: initial?.activityCodes ?? [],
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

// An activity the front has no words for yet shows its code.
function activityLabel(code: string): string {
  const key = `activity.${code}`;
  const label = t(key);
  return label === `${TRANSLATION_KEY}.${key}` ? code : label;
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
