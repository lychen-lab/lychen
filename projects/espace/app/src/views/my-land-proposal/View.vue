<template>
  <section class="flex flex-col gap-6">
    <RouterLink
      :to="{ name: ROUTE_MY_LAND_PROPOSALS.name, query: state ? { state } : {} }"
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
          <LandProposalStateBadge :state="proposal.place" />
        </div>
        <p
          v-if="state"
          class="text-sm text-on-surface/60"
        >
          {{ t(`state_hint.${state}`) }}
        </p>
      </div>

      <div
        v-if="state === AREA_PROPOSAL_STATE.Draft && proposal.rejectionReason"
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
        :photos="proposal.photos ?? []"
        :editable="state === AREA_PROPOSAL_STATE.Draft"
        :uploading="uploading"
        :busy="photoArranging"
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
          v-if="!proposal.activities?.length"
          class="text-sm text-on-surface/60"
        >
          {{ t('no_activity') }}
        </p>
        <div class="flex flex-wrap gap-2">
          <span
            v-for="code in proposal.activities"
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
        <template v-if="state === AREA_PROPOSAL_STATE.Draft">
          <RouterLink
            :to="{ name: ROUTE_LAND_PROPOSAL_EDIT.name, params: { uuid: proposal.uuid } }"
          >
            <Button
              variant="outline"
              :label="t('edit')"
            />
          </RouterLink>
          <Button
            :label="t('submit')"
            :loading="submission.isPending.value"
            :disabled="busy || photosChanging"
            @click="run(submission, proposal.uuid)"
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
          @confirm="run(archival, proposal.uuid)"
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
          @confirm="remove(proposal.uuid)"
        />
        <RouterLink
          v-if="state === AREA_PROPOSAL_STATE.Published"
          :to="{ name: ROUTE_LAND_PROPOSAL.name, params: { uuid: proposal.uuid } }"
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
import { AREA_PROPOSAL_STATE } from '@lychen/vue-business-espace-core/area-proposal/immutable/areaProposalState';
import { oneOf } from '@lychen/typescript-utils/transformers/oneOf';
import LandProposalStateBadge from '@lychen/vue-business-espace-core/area-proposal/components/badge/LandProposalStateBadge.vue';
import LandProposalCharacteristics from '@lychen/vue-business-espace-core/area-proposal/components/characteristics/LandProposalCharacteristics.vue';
import LandProposalPhotosEditor from '@lychen/vue-business-espace-core/area-proposal/components/photos-editor/LandProposalPhotosEditor.vue';
import LandProposalRules from '@lychen/vue-business-espace-core/area-proposal/components/rules/LandProposalRules.vue';
import { useUploadAreaProposalPhoto } from '@lychen/vue-business-espace-api/composables/use-upload-area-proposal-photo/useUploadAreaProposalPhoto';
import { useDeleteAreaProposalPhoto } from '@lychen/vue-business-espace-api/endpoints/area-proposal-photo/delete-area-proposal-photo';
import { useMoveAreaProposalPhoto } from '@lychen/vue-business-espace-api/endpoints/area-proposal-photo/move-area-proposal-photo';
import { Button } from '@lychen/vue-components-core/button';
import { Skeleton } from '@lychen/vue-components-core/skeleton';
import { useArchiveAreaProposal } from '@lychen/vue-business-espace-api/endpoints/area-proposal/archive-area-proposal';
import { useDeleteAreaProposal } from '@lychen/vue-business-espace-api/endpoints/area-proposal/delete-area-proposal';
import { useGetAreaProposal } from '@lychen/vue-business-espace-api/endpoints/area-proposal/get-area-proposal';
import { useSubmitAreaProposal } from '@lychen/vue-business-espace-api/endpoints/area-proposal/submit-area-proposal';
import { useI18nExtended } from '@lychen/vue-i18n/composables/useI18nExtended';
import IconArrowLeft from '@lychen/vue-icons/IconArrowLeft.vue';
import { useActivities } from '@/composables/useActivities';
import { ROUTE_LAND_PROPOSAL } from '@/views/land-proposal';
import { ROUTE_LAND_PROPOSAL_EDIT } from '@/views/land-proposal-form';
import { ROUTE_MY_LAND_PROPOSALS } from '@/views/my-land-proposals';
import ConfirmDialog from './ConfirmDialog.vue';
import { MESSAGES, TRANSLATION_KEY } from './i18n';
import {
  actionErrorKey,
  canArchiveIn,
  canDeleteIn,
  deletionErrorKey,
  photoErrorKey,
} from './ownerActions';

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
const query = useGetAreaProposal(uuid, { retry: false });
const proposal = computed(() => query.data.value);
// Undefined for a state this front does not know yet: no hint, and no action but reading.
const state = computed(() => oneOf(AREA_PROPOSAL_STATE, proposal.value?.place));

const submission = useSubmitAreaProposal();
const archival = useArchiveAreaProposal();
const deletion = useDeleteAreaProposal();

const busy = computed(
  () => submission.isPending.value || archival.isPending.value || deletion.isPending.value,
);
const canArchive = computed(() => canArchiveIn(state.value));
const canDelete = computed(() => canDeleteIn(state.value));

function area(value: number | null | undefined): string {
  return value == null ? '–' : n(value, 'square-meter');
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
    { label: t('altitude'), value: data.altitude == null ? '–' : n(data.altitude, 'meter') },
  ];
});

// The last action's failure, worded by what the API answered.
const lastErrorKey = ref<ReturnType<typeof deletionErrorKey>>();
const actionError = computed(() => lastErrorKey.value && t(lastErrorKey.value));

type Transition = ReturnType<typeof useSubmitAreaProposal>;

function run(transition: Transition, target: string) {
  lastErrorKey.value = undefined;
  transition.mutate(target, {
    onError: (error) => (lastErrorKey.value = actionErrorKey(readApiStatus(error))),
  });
}

function remove(target: string) {
  lastErrorKey.value = undefined;
  deletion.mutate(target, {
    onSuccess: () => void router.replace({ name: ROUTE_MY_LAND_PROPOSALS.name }),
    onError: (error) => (lastErrorKey.value = deletionErrorKey(readApiStatus(error))),
  });
}

// The photos: each upload runs its three steps (`useUploadAreaProposalPhoto`), one file after the
// other, so that they take their places in the order chosen. The upkeep refetches the proposal.
const upload = useUploadAreaProposalPhoto();
const photoMove = useMoveAreaProposalPhoto();
const photoRemoval = useDeleteAreaProposalPhoto();
const uploading = ref(0);
const photoArranging = computed(() => photoMove.isPending.value || photoRemoval.isPending.value);
// Once submitted, the proposal takes no photo any more: those still on their way would be lost.
const photosChanging = computed(() => uploading.value > 0 || photoArranging.value);
const photoFailure = ref<unknown>();
const photoError = computed(() =>
  photoFailure.value === undefined ? undefined : t(photoErrorKey(photoFailure.value)),
);

async function addPhotos(files: File[]) {
  const proposalUuid = proposal.value?.uuid;
  if (!proposalUuid) {
    return;
  }
  photoFailure.value = undefined;
  uploading.value += files.length;
  for (const file of files) {
    try {
      await upload.mutateAsync({ proposalUuid, file });
    } catch (error) {
      photoFailure.value = error;
    } finally {
      uploading.value -= 1;
    }
  }
}

function movePhoto(photo: string, position: number) {
  const proposalUuid = proposal.value?.uuid;
  if (proposalUuid) {
    photoFailure.value = undefined;
    photoMove.mutate(
      { uuid: photo, proposalUuid, position },
      { onError: (error) => (photoFailure.value = error) },
    );
  }
}

function removePhoto(photo: string) {
  const proposalUuid = proposal.value?.uuid;
  if (proposalUuid) {
    photoFailure.value = undefined;
    photoRemoval.mutate(
      { uuid: photo, proposalUuid },
      { onError: (error) => (photoFailure.value = error) },
    );
  }
}
</script>
