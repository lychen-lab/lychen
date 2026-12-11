<template>
  <section class="flex flex-col gap-6">
    <div class="flex flex-col gap-1">
      <h1 class="text-2xl font-bold">{{ uuid ? t('edit_title') : t('new_title') }}</h1>
      <p
        v-if="!uuid"
        class="text-sm text-on-surface/60"
      >
        {{ t('new_hint') }}
      </p>
    </div>

    <div
      v-if="uuid && proposal.isError.value && !proposal.data.value"
      class="flex flex-col items-start gap-3"
    >
      <p
        role="alert"
        class="text-negative"
      >
        {{ t('load_error') }}
      </p>
      <RouterLink :to="{ name: ROUTE_MY_LAND_PROPOSALS.name }">
        <Button
          variant="outline"
          :label="t('back_to_list')"
        />
      </RouterLink>
    </div>
    <Skeleton
      v-else-if="uuid && !proposal.data.value"
      class="h-96"
    />
    <div
      v-else-if="proposal.data.value && proposal.data.value.state !== AREA_PROPOSAL_STATE.Draft"
      class="flex flex-col items-start gap-3"
    >
      <p role="alert">{{ conflict ? t('conflict') : t('not_editable') }}</p>
      <RouterLink :to="{ name: ROUTE_MY_LAND_PROPOSAL.name, params: { uuid } }">
        <Button
          variant="outline"
          :label="t('back')"
        />
      </RouterLink>
    </div>
    <LandProposalForm
      v-else
      :key="uuid ?? 'new'"
      :mode="uuid ? 'edit' : 'create'"
      :initial-values="proposal.data.value"
      :activities="activities"
      :activities-loading="activityPage.isPending.value"
      :submitting="create.isPending.value || update.isPending.value"
      :error-message="errorMessage"
      :field-errors="fieldErrors"
      @submit="save"
    />
  </section>
</template>

<script lang="ts" setup>
import { computed } from 'vue';
import { RouterLink, useRoute, useRouter } from 'vue-router';
import { readApiStatus } from '@lychen/typescript-api-client/readApiStatus';
import { readApiFieldErrors } from '@lychen/typescript-api-client/readApiViolations';
import {
  AREA_PROPOSAL_STATE,
  type AreaProposalCreateInput,
} from '@lychen/typescript-front-model-business/area/AreaProposal';
import { LandProposalForm } from '@lychen/vue-components-business/land-proposal/form';
import { Button } from '@lychen/vue-components-core/button';
import { Skeleton } from '@lychen/vue-components-core/skeleton';
import { useGetAreaActivities } from '@lychen/vue-espace-api/endpoint/area-activity/get-area-activities';
import { useCreateAreaProposal } from '@lychen/vue-espace-api/endpoint/area-proposal/create-area-proposal';
import { useGetAreaProposal } from '@lychen/vue-espace-api/endpoint/area-proposal/get-area-proposal';
import { useUpdateAreaProposal } from '@lychen/vue-espace-api/endpoint/area-proposal/update-area-proposal';
import { useI18nExtended } from '@lychen/vue-i18n/composables/useI18nExtended';
import { ROUTE_MY_LAND_PROPOSAL } from '@/views/my-land-proposal';
import { ROUTE_MY_LAND_PROPOSALS } from '@/views/my-land-proposals';
import { MESSAGES, TRANSLATION_KEY } from './i18n';
import { toFormFieldErrors } from './toFormFieldErrors';

const { t } = useI18nExtended({ messages: MESSAGES, rootKey: TRANSLATION_KEY, prefixed: true });

const route = useRoute();
const router = useRouter();

// `/my-land-proposals/new` has no uuid, `/my-land-proposals/:uuid/edit` has one: the same screen
// serves both.
const uuid = computed(() =>
  typeof route.params.uuid === 'string' ? route.params.uuid : undefined,
);

// No retries: an unknown proposal (404) is not worth waiting for. Live: if moderation or another
// tab moves it out of draft, the form gives way to the reason it can no longer be edited.
const proposal = useGetAreaProposal(uuid, { retry: false, live: true });
const activityPage = useGetAreaActivities({ pagination: false });
const activities = computed(() =>
  (activityPage.data.value?.member ?? []).flatMap((activity) =>
    activity.code ? [{ id: activity.id, code: activity.code }] : [],
  ),
);

const create = useCreateAreaProposal();
const update = useUpdateAreaProposal();
const saveError = computed(() => create.error.value ?? update.error.value);

// The edit's 409: the proposal is no longer a draft. Its upkeep refetches it, and the screen
// says why the form went away.
const conflict = computed(() => readApiStatus(saveError.value) === 409);

// A 422's violations show under their fields, a sentence above the button says so.
const fieldErrors = computed(() => toFormFieldErrors(readApiFieldErrors(saveError.value)));
const errorMessage = computed(() => {
  if (!saveError.value) {
    return undefined;
  }
  return Object.keys(fieldErrors.value).length > 0 ? t('error_fields') : t('error');
});

function save(input: AreaProposalCreateInput) {
  const id = uuid.value;
  if (id) {
    update.mutate(
      { id, input },
      {
        onSuccess: () =>
          void router.push({ name: ROUTE_MY_LAND_PROPOSAL.name, params: { uuid: id } }),
      },
    );
    return;
  }
  create.mutate(input, {
    // The form leaves the history: back from the new draft goes to the list.
    onSuccess: (created) =>
      void router.replace({ name: ROUTE_MY_LAND_PROPOSAL.name, params: { uuid: created.id } }),
  });
}
</script>
