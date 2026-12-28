<template>
  <div class="flex flex-col gap-4">
    <button
      class="flex items-center gap-2 self-start text-sm text-on-surface/70 hover:text-on-surface"
      @click="backToQueue"
    >
      <IconArrowLeft class="size-4" />
      {{ t('listing.back') }}
    </button>

    <QueryState
      :is-pending="isPending"
      :is-error="isError"
      :error-text="isNotFound ? t('listing.not_found') : t('listing.error')"
      @retry="refetch()"
    >
      <article
        v-if="listing"
        class="flex flex-col gap-6"
      >
        <header class="flex flex-col gap-2">
          <p class="self-start rounded-full bg-surface-container px-3 py-1 text-xs font-medium">
            {{ isProposal ? t('listing.kind_proposal') : t('listing.kind_request') }}
          </p>
          <h1 class="text-2xl leading-tight font-bold">{{ listing.title }}</h1>
          <p
            v-if="listing.city"
            class="flex items-center gap-1.5 text-sm text-on-surface/60"
          >
            <IconMapPin class="size-4 shrink-0" />
            {{ listing.city }}
          </p>
        </header>

        <!-- Handled while on screen by another moderator: the live proposal tells. Not while
             this screen's own decision is under way, which changes the state just the same. -->
        <p
          v-if="!listing.isPending && !isActing && !isDecidedHere"
          class="rounded-2xl bg-warning p-4 text-sm text-on-warning"
          role="status"
        >
          {{ t('listing.already_handled') }}
        </p>

        <dl class="flex flex-col gap-2 rounded-2xl bg-surface-container p-4 text-sm">
          <div class="flex justify-between gap-4">
            <dt class="text-on-surface/60">{{ t('listing.author') }}</dt>
            <dd class="font-medium">{{ listing.author || t('listing.unknown_author') }}</dd>
          </div>
          <div
            v-if="listing.createdAt"
            class="flex justify-between gap-4"
          >
            <dt class="text-on-surface/60">{{ t('listing.created_at') }}</dt>
            <dd class="font-medium">{{ d(new Date(listing.createdAt), 'long') }}</dd>
          </div>
          <div
            v-for="figure in listing.figures"
            :key="figure.label"
            class="flex justify-between gap-4"
          >
            <dt class="text-on-surface/60">{{ figure.label }}</dt>
            <dd class="font-medium">{{ figure.value }}</dd>
          </div>
        </dl>

        <!-- Nothing in place of photos that are not there: an illustration is not to be judged. -->
        <div
          v-if="proposal?.photos?.length"
          class="aspect-4/3 w-full overflow-hidden rounded-2xl"
        >
          <LandProposalGallery
            :photos="proposal.photos"
            :title="proposal.title ?? ''"
            :placeholder="AREA_PLACEHOLDER_IMAGE"
          />
        </div>

        <section class="flex flex-col gap-2">
          <h2 class="font-semibold">{{ t('listing.description') }}</h2>
          <p class="text-sm leading-relaxed whitespace-pre-line text-on-surface/70">
            {{ listing.description }}
          </p>
        </section>

        <template v-if="proposal">
          <LandProposalCharacteristics :proposal="proposal" />
          <LandProposalRules :rules="proposal.rules" />
        </template>

        <section
          v-if="listing.activities.length"
          class="flex flex-col gap-3"
        >
          <h2 class="font-semibold">{{ t('listing.activities') }}</h2>
          <ul class="flex flex-wrap gap-2">
            <li
              v-for="code in listing.activities"
              :key="code"
              class="rounded-full bg-lime-50 px-3 py-1 text-xs font-medium text-lime-800"
            >
              {{ activityLabel(code) }}
            </li>
          </ul>
        </section>

        <div
          v-if="listing.isPending"
          class="flex gap-3"
        >
          <Button
            class="flex-1"
            variant="negative"
            :disabled="isActing"
            @click="isRejecting = true"
          >
            {{ t('actions.reject') }}
          </Button>
          <Button
            class="flex-1"
            variant="positive"
            :loading="isAccepting"
            :disabled="isActing"
            @click="onAccept"
          >
            {{ isProposal ? t('actions.publish') : t('actions.approve') }}
          </Button>
        </div>
      </article>
    </QueryState>

    <RejectDialog
      v-model:open="isRejecting"
      :is-pending="isRejectPending"
      @submit="onReject"
    />
  </div>
</template>

<script lang="ts" setup>
import { computed, ref } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import LandProposalCharacteristics from '@lychen/vue-business-espace-core/area-proposal/components/characteristics/LandProposalCharacteristics.vue';
import LandProposalGallery from '@lychen/vue-business-espace-core/area-proposal/components/gallery/LandProposalGallery.vue';
import LandProposalRules from '@lychen/vue-business-espace-core/area-proposal/components/rules/LandProposalRules.vue';
import { AREA_PROPOSAL_STATE } from '@lychen/vue-business-espace-core/area-proposal/immutable/areaProposalState';
import { AREA_REQUEST_STATE } from '@lychen/vue-business-espace-core/area-request/immutable/areaRequestState';
import { useI18nExtended } from '@lychen/vue-i18n/composables/useI18nExtended';
import { useGetAreaProposal } from '@lychen/vue-business-espace-api/endpoints/area-proposal/get-area-proposal';
import {
  isAlreadyModerated,
  usePublishAreaProposal,
} from '@lychen/vue-business-espace-api/endpoints/area-proposal/publish-area-proposal';
import { useRejectAreaProposal } from '@lychen/vue-business-espace-api/endpoints/area-proposal/reject-area-proposal';
import { useApproveAreaRequest } from '@lychen/vue-business-espace-api/endpoints/area-request/approve-area-request';
import { useGetAreaRequest } from '@lychen/vue-business-espace-api/endpoints/area-request/get-area-request';
import { useRejectAreaRequest } from '@lychen/vue-business-espace-api/endpoints/area-request/reject-area-request';
import { Button } from '@lychen/vue-components-core/button';
import { toast } from '@lychen/vue-components-core/toast/use-toast';
import IconArrowLeft from '@lychen/vue-icons/IconArrowLeft.vue';
import IconMapPin from '@lychen/vue-icons/IconMapPin.vue';
import QueryState from '@/components/QueryState.vue';
import { useActivities } from '@/composables/useActivities';
import { AREA_PLACEHOLDER_IMAGE, fullName } from '@/helpers/cards';
import { isNotFoundError } from '@/helpers/errors';
import { MODERATION_TAB, ROUTE_MODERATION, toModerationTab } from '@/views/moderation';
import { MESSAGES, TRANSLATION_KEY } from '@/views/moderation/i18n';
import RejectDialog from './RejectDialog.vue';

const { t, n, d } = useI18nExtended({
  messages: MESSAGES,
  rootKey: TRANSLATION_KEY,
  prefixed: true,
});

const route = useRoute();
const router = useRouter();
const tab = computed(() => toModerationTab(route.params.tab));
const uuid = computed(() => String(route.params.uuid));
const isProposal = computed(() => tab.value === MODERATION_TAB.Proposals);

const { activityLabel } = useActivities();

// What is not there, or no longer readable (a draft again), will not appear by asking again.
function retry(failureCount: number, failure: Error) {
  return !isNotFoundError(failure) && failureCount < 3;
}

// Only the query of this listing's kind runs: the other waits for a uuid that never comes.
const proposalQuery = useGetAreaProposal(() => (isProposal.value ? uuid.value : undefined), {
  retry,
});
const requestQuery = useGetAreaRequest(() => (isProposal.value ? undefined : uuid.value), {
  retry,
});
const query = computed(() => (isProposal.value ? proposalQuery : requestQuery));

const isPending = computed(() => query.value.isPending.value);
const isError = computed(() => query.value.isError.value);
const isNotFound = computed(() => isNotFoundError(query.value.error.value));
function refetch() {
  return query.value.refetch();
}

// What only a proposal has, its photos, its rules…: publishing it shows it all, so does this.
const proposal = computed(() => (isProposal.value ? proposalQuery.data.value : undefined));

/** The listing as this screen shows it, whatever its kind. */
const listing = computed(() => {
  if (isProposal.value) {
    const data = proposal.value;
    return (
      data && {
        title: data.title,
        description: data.description,
        city: [data.postalCode, data.city].filter(Boolean).join(' '),
        activities: data.activities ?? [],
        author: fullName(data.proposerFirstName, data.proposerLastName),
        createdAt: data.createdAt,
        isPending: data.place === AREA_PROPOSAL_STATE.Verification,
        figures: [
          {
            label: t('listing.surface_to_share'),
            value: data.surfaceToShare,
            unit: 'square-meter',
          },
          { label: t('listing.surface_total'), value: data.surfaceTotal, unit: 'square-meter' },
          { label: t('listing.altitude'), value: data.altitude, unit: 'meter' },
        ].flatMap(({ label, value, unit }) =>
          value == null ? [] : [{ label, value: n(value, unit) }],
        ),
      }
    );
  }
  const request = requestQuery.data.value;
  return (
    request && {
      title: request.title,
      description: request.description,
      city: request.city,
      activities: request.activities ?? [],
      author: fullName(request.requesterFirstName, request.requesterLastName),
      createdAt: request.createdAt,
      isPending: request.place === AREA_REQUEST_STATE.PendingValidation,
      figures:
        request.minimalSurfaceRequested == null
          ? []
          : [
              {
                label: t('listing.minimal_surface'),
                value: n(request.minimalSurfaceRequested, 'square-meter'),
              },
            ],
    }
  );
});

const publish = usePublishAreaProposal();
const approve = useApproveAreaRequest();
const rejectProposal = useRejectAreaProposal();
const rejectRequest = useRejectAreaRequest();

const isAccepting = computed(() => publish.isPending.value || approve.isPending.value);
const isRejectPending = computed(
  () => rejectProposal.isPending.value || rejectRequest.isPending.value,
);
const isActing = computed(() => isAccepting.value || isRejectPending.value);
const isRejecting = ref(false);
// Set once this screen's decision went through: the cache holds the new state before the
// screen leaves, and it must not read as someone else's.
const isDecidedHere = ref(false);

function backToQueue() {
  void router.replace({ name: ROUTE_MODERATION.name, query: { tab: tab.value } });
}

/** The listing leaves the queue: the mutation refetched it, the screen goes back to it. */
function done(message: string) {
  isDecidedHere.value = true;
  isRejecting.value = false;
  toast({ title: message, variant: 'positive' });
  backToQueue();
}

function failed(error: Error) {
  if (isAlreadyModerated(error)) {
    // The mutation refetched the listing and the queues: it is no longer waiting.
    isRejecting.value = false;
    // A 409 is a decision made elsewhere; a 404 may be one too (a draft again), or the API
    // no longer sees this user as a moderator: it cannot tell which.
    toast({
      title: isNotFoundError(error) ? t('actions.unavailable') : t('actions.already_handled'),
    });
    backToQueue();
    return;
  }
  toast({ title: t('actions.error'), variant: 'negative' });
}

function onAccept() {
  if (isProposal.value) {
    publish.mutate(uuid.value, { onSuccess: () => done(t('actions.published')), onError: failed });
  } else {
    approve.mutate(uuid.value, { onSuccess: () => done(t('actions.approved')), onError: failed });
  }
}

function onReject(rejectionReason: string) {
  const variables = { uuid: uuid.value, body: { rejectionReason } };
  const callbacks = { onSuccess: () => done(t('actions.rejected')), onError: failed };
  if (isProposal.value) {
    rejectProposal.mutate(variables, callbacks);
  } else {
    rejectRequest.mutate(variables, callbacks);
  }
}
</script>
