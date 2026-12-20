<template>
  <section class="flex flex-col gap-6">
    <RouterLink
      :to="{ name: ROUTE_MY_LAND_PROPOSALS.name, query: proposal ? { state: proposal.state } : {} }"
      class="flex items-center gap-1 text-sm text-on-surface/60"
    >
      <IconArrowLeft class="size-4" />
      {{ t('back') }}
    </RouterLink>

    <p
      v-if="query.isError.value && !proposal"
      role="alert"
      class="text-negative"
    >
      {{ t('load_error') }}
    </p>
    <Skeleton
      v-else-if="!proposal"
      class="h-96"
    />
    <template v-else>
      <div class="flex flex-col gap-2">
        <div class="flex flex-row items-start justify-between gap-3">
          <h1 class="text-2xl font-bold">{{ proposal.title }}</h1>
          <LandProposalStateBadge :state="proposal.state" />
        </div>
        <p
          v-if="proposal.state"
          class="text-sm text-on-surface/60"
        >
          {{ t(`state_hint.${proposal.state}`) }}
        </p>
      </div>

      <div
        v-if="proposal.state === AREA_PROPOSAL_STATE.Draft && proposal.rejectionReason"
        role="status"
        class="flex flex-col gap-1 rounded-2xl border border-warning bg-warning/10 p-4"
      >
        <p class="font-semibold">{{ t('rejected_title') }}</p>
        <p
          class="text-sm whitespace-pre-line"
          data-rejection-reason
        >
          {{ proposal.rejectionReason }}
        </p>
        <p class="text-xs text-on-surface/60">{{ t('rejected_hint') }}</p>
      </div>

      <p class="text-sm leading-relaxed whitespace-pre-line text-on-surface/80">
        {{ proposal.description }}
      </p>
      <LandProposalPhotosEditor
        :photos="proposal.photos"
        :editable="proposal.state === AREA_PROPOSAL_STATE.Draft"
        :uploading="uploading"
        :busy="photoMove.isPending.value || photoRemoval.isPending.value"
        :error-message="photoError"
        @add="addPhotos"
        @move="movePhoto"
        @remove="removePhoto"
      />

      <dl class="grid grid-cols-2 gap-2">
        <div
          v-for="detail in details"
          :key="detail.label"
          class="flex flex-col gap-1 rounded-xl bg-surface-container p-3"
        >
          <dt class="text-xs text-on-surface/50">{{ detail.label }}</dt>
          <dd class="text-sm font-medium">{{ detail.value }}</dd>
        </div>
      </dl>

      <LandProposalCharacteristics :proposal="proposal" />
      <LandProposalRules :rules="proposal.rules" />
      <div class="flex flex-col gap-2">
        <h2 class="font-semibold">{{ t('activities') }}</h2>
        <p
          v-if="proposal.activityCodes.length === 0"
          class="text-sm text-on-surface/60"
        >
          {{ t('no_activity') }}
        </p>
        <div class="flex flex-wrap gap-2">
          <span
            v-for="code in proposal.activityCodes"
            :key="code"
            class="rounded-full bg-lime-50 px-3 py-1 text-xs font-medium text-lime-800"
          >
            {{ activityLabel(code) }}
          </span>
        </div>
      </div>

      <p
        v-if="actionError"
        role="alert"
        class="text-sm text-negative"
      >
        {{ actionError }}
      </p>

      <div class="flex flex-row flex-wrap gap-3">
        <template v-if="proposal.state === AREA_PROPOSAL_STATE.Draft">
          <RouterLink :to="{ name: ROUTE_LAND_PROPOSAL_EDIT.name, params: { uuid: proposal.id } }">
            <Button
              variant="outline"
              :label="t('edit')"
            />
          </RouterLink>
          <Button
            :label="t('submit')"
            :loading="submission.isPending.value"
            :disabled="busy"
            @click="run(submission, proposal.id)"
          />
        </template>
        <ConfirmDialog
          v-if="canArchive"
          :trigger-label="t('archive')"
          :title="t('archive_title', { title: proposal.title })"
          :description="t('archive_description')"
          :confirm-label="t('archive_confirm')"
          :cancel-label="t('cancel')"
          :loading="archival.isPending.value"
          :disabled="busy"
          @confirm="run(archival, proposal.id)"
        />
        <ConfirmDialog
          v-if="canDelete"
          trigger-variant="ghost"
          :trigger-label="t('delete')"
          :title="t('delete_title', { title: proposal.title })"
          :description="t('delete_description')"
          :confirm-label="t('delete_confirm')"
          :cancel-label="t('cancel')"
          :loading="deletion.isPending.value"
          :disabled="busy"
          @confirm="remove(proposal.id)"
        />
        <RouterLink
          v-if="proposal.state === AREA_PROPOSAL_STATE.Published"
          :to="{ name: ROUTE_LAND_PROPOSAL.name, params: { uuid: proposal.id } }"
        >
          <Button
            variant="ghost"
            :label="t('view_public')"
          />
        </RouterLink>
      </div>
    </template>
  </section>
</template>

<script lang="ts" setup>
import { computed, ref } from 'vue';
import { RouterLink, useRoute, useRouter } from 'vue-router';
import { readApiStatus } from '@lychen/typescript-api-client/readApiStatus';
import { AREA_PROPOSAL_STATE } from '@lychen/typescript-front-model-business/area/AreaProposal';
import LandProposalCharacteristics from '@lychen/vue-espace/components/land-proposal-characteristics/LandProposalCharacteristics.vue';
import LandProposalPhotosEditor from '@lychen/vue-espace/components/land-proposal-photos-editor/LandProposalPhotosEditor.vue';
import LandProposalRules from '@lychen/vue-espace/components/land-proposal-rules/LandProposalRules.vue';
import LandProposalStateBadge from '@lychen/vue-espace/components/land-proposal-state-badge/LandProposalStateBadge.vue';
import { useUploadAreaProposalPhoto } from '@lychen/vue-espace-api/composables/use-upload-area-proposal-photo/useUploadAreaProposalPhoto';
import { useDeleteAreaProposalPhoto } from '@lychen/vue-espace-api/endpoint/area-proposal-photo/delete-area-proposal-photo';
import { useMoveAreaProposalPhoto } from '@lychen/vue-espace-api/endpoint/area-proposal-photo/move-area-proposal-photo';
import { Button } from '@lychen/vue-components-core/button';
import { Skeleton } from '@lychen/vue-components-core/skeleton';
import { useArchiveAreaProposal } from '@lychen/vue-espace-api/endpoint/area-proposal/archive-area-proposal';
import { useDeleteAreaProposal } from '@lychen/vue-espace-api/endpoint/area-proposal/delete-area-proposal';
import { useGetAreaProposal } from '@lychen/vue-espace-api/endpoint/area-proposal/get-area-proposal';
import { useSubmitAreaProposal } from '@lychen/vue-espace-api/endpoint/area-proposal/submit-area-proposal';
import { useI18nExtended } from '@lychen/vue-i18n/composables/useI18nExtended';
import IconArrowLeft from '@lychen/vue-icons/IconArrowLeft.vue';
import { useActivities } from '@/composables/useActivities';
import { ROUTE_LAND_PROPOSAL } from '@/views/land-proposal';
import { ROUTE_LAND_PROPOSAL_EDIT } from '@/views/land-proposal-form';
import { ROUTE_MY_LAND_PROPOSALS } from '@/views/my-land-proposals';
import ConfirmDialog from './ConfirmDialog.vue';
import { MESSAGES, TRANSLATION_KEY } from './i18n';
import { actionErrorKey, canArchiveIn, canDeleteIn, photoErrorKey } from './ownerActions';

const { t, n } = useI18nExtended({
  messages: MESSAGES,
  rootKey: TRANSLATION_KEY,
  prefixed: true,
});

const { activityLabel } = useActivities();

const route = useRoute();
const router = useRouter();
const uuid = computed(() => String(route.params.uuid));

// Live: moderation's decision shows as it is made. A proposal sent back to draft is read again
// with a GET, the only way to its rejection reason.
const query = useGetAreaProposal(uuid, { retry: false, live: true });
const proposal = computed(() => query.data.value);

const submission = useSubmitAreaProposal();
const archival = useArchiveAreaProposal();
const deletion = useDeleteAreaProposal();

const busy = computed(
  () => submission.isPending.value || archival.isPending.value || deletion.isPending.value,
);
const canArchive = computed(() => canArchiveIn(proposal.value?.state));
const canDelete = computed(() => canDeleteIn(proposal.value?.state));

function area(value: number | undefined): string {
  return value === undefined ? '–' : n(value, 'square-meter');
}

const details = computed(() => {
  const data = proposal.value;
  if (!data) {
    return [];
  }
  return [
    { label: t('surface_total'), value: area(data.surfaceTotal) },
    { label: t('surface_to_share'), value: area(data.surfaceToShare) },
    { label: t('city'), value: [data.postalCode, data.city].filter(Boolean).join(' ') || '–' },
    { label: t('altitude'), value: data.altitude === undefined ? '–' : n(data.altitude, 'meter') },
  ];
});

// The last action's failure, worded by what the API answered (`actionErrorKey`).
const lastError = ref<unknown>();
const actionError = computed(() =>
  lastError.value === undefined ? undefined : t(actionErrorKey(readApiStatus(lastError.value))),
);

type Transition = ReturnType<typeof useSubmitAreaProposal>;

function run(transition: Transition, id: string) {
  lastError.value = undefined;
  transition.mutate(id, { onError: (error) => (lastError.value = error) });
}

function remove(id: string) {
  lastError.value = undefined;
  deletion.mutate(id, {
    onSuccess: () => void router.replace({ name: ROUTE_MY_LAND_PROPOSALS.name }),
    onError: (error) => (lastError.value = error),
  });
}

// The photos: each upload runs its three steps (`useUploadAreaProposalPhoto`), one file after the
// other, so that they take their places in the order chosen. The upkeep refetches the proposal.
const upload = useUploadAreaProposalPhoto();
const photoMove = useMoveAreaProposalPhoto();
const photoRemoval = useDeleteAreaProposalPhoto();
const uploading = ref(0);
const photoFailure = ref<unknown>();
const photoError = computed(() =>
  photoFailure.value === undefined ? undefined : t(photoErrorKey(photoFailure.value)),
);

async function addPhotos(files: File[]) {
  const proposalId = proposal.value?.id;
  if (!proposalId) {
    return;
  }
  photoFailure.value = undefined;
  uploading.value += files.length;
  for (const file of files) {
    try {
      await upload.mutateAsync({ proposalId, file });
    } catch (error) {
      photoFailure.value = error;
    } finally {
      uploading.value -= 1;
    }
  }
}

function movePhoto(id: string, position: number) {
  const proposalId = proposal.value?.id;
  if (proposalId) {
    photoFailure.value = undefined;
    photoMove.mutate(
      { id, proposalId, position },
      { onError: (error) => (photoFailure.value = error) },
    );
  }
}

function removePhoto(id: string) {
  const proposalId = proposal.value?.id;
  if (proposalId) {
    photoFailure.value = undefined;
    photoRemoval.mutate({ id, proposalId }, { onError: (error) => (photoFailure.value = error) });
  }
}
</script>
