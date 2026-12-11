<template>
  <section class="flex flex-col gap-6">
    <div class="flex flex-col gap-1">
      <div class="flex flex-row items-center justify-between gap-4">
        <h2 class="text-2xl font-bold">Espaces proposés</h2>
        <RouterLink :to="{ name: ROUTE_LAND_PROPOSAL_NEW.name }">
          <Button size="sm">Proposer un espace</Button>
        </RouterLink>
      </div>
      <p class="text-sm text-on-surface/60">
        {{ totalItems }} terrain{{ totalItems !== 1 ? 's' : '' }} disponible{{
          totalItems !== 1 ? 's' : ''
        }}
      </p>
    </div>

    <p
      v-if="isPending"
      class="text-sm text-on-surface/60"
    >
      Chargement des terrains…
    </p>
    <p
      v-else-if="isLoadingError"
      class="text-sm text-red-700"
    >
      Impossible de charger les terrains.
    </p>
    <p
      v-else-if="proposals.length === 0"
      class="text-sm text-on-surface/60"
    >
      Aucun terrain disponible pour le moment.
    </p>
    <div
      v-else
      class="grid grid-cols-2 gap-3"
    >
      <RouterLink
        v-for="proposal in proposals"
        :key="proposal.uuid"
        :to="{ name: ROUTE_LAND_PROPOSAL.name, params: { uuid: proposal.uuid } }"
        class="contents"
      >
        <Card
          v-bind="proposal"
          :clickable="true"
          :display-city="true"
          :display-favorite-button="true"
          :is-favorite="favorites.has(proposal.uuid)"
          class="w-full max-w-full! min-w-0!"
          @favorite.prevent="toggleFavorite(proposal.uuid)"
        />
      </RouterLink>
    </div>

    <Button
      v-if="isFetchNextPageError"
      class="self-center"
      @click="fetchNextPage()"
    >
      Réessayer
    </Button>
    <div
      v-else-if="hasNextPage && !isFetching"
      ref="sentinel"
      class="h-px"
    />
    <p
      v-if="isFetchingNextPage"
      class="text-center text-sm text-on-surface/60"
    >
      Chargement…
    </p>
  </section>
</template>

<script lang="ts" setup>
import { useIntersectionObserver } from '@vueuse/core';
import { computed, ref, useTemplateRef } from 'vue';
import { RouterLink } from 'vue-router';
import { useI18nExtended } from '@lychen/vue-i18n/composables/useI18nExtended';
import { useGetInfiniteAreaProposals } from '@lychen/vue-espace-api/endpoint/area-proposal/get-area-proposals';
import { Button } from '@lychen/vue-components-core/button';
import { Card } from '@lychen/vue-components-business/land-proposal/card';
import type { LandProposal } from '@lychen/vue-components-business/land-proposal/card';
import { MESSAGES, TRANSLATION_KEY } from './i18n';
import { ROUTE_LAND_PROPOSAL } from '@/views/land-proposal';
import { ROUTE_LAND_PROPOSAL_NEW } from '@/views/land-proposal-form';

// Image de remplacement en attendant la modélisation des médias côté API (lot 2).
const PLACEHOLDER_IMAGE = 'https://images.pexels.com/photos/59321/pexels-photo-59321.jpeg';

useI18nExtended({ messages: MESSAGES, rootKey: TRANSLATION_KEY, prefixed: true });

// Live: any proposal created, edited or deleted, by anyone, refetches every loaded page.
const {
  data,
  isPending,
  isLoadingError,
  isFetching,
  isFetchingNextPage,
  isFetchNextPageError,
  hasNextPage,
  fetchNextPage,
} = useGetInfiniteAreaProposals({}, { live: true });

const totalItems = computed(() => data.value?.pages.at(-1)?.totalItems ?? 0);

// The sentinel is only there while a next page can be loaded, so it is observed anew after
// each one: pages too short to push it off the screen load the next one. It is gone after an
// error, or the same request would be sent again and again.
useIntersectionObserver(
  useTemplateRef<HTMLElement>('sentinel'),
  ([entry]) => {
    if (entry?.isIntersecting) {
      void fetchNextPage();
    }
  },
  { rootMargin: '400px' },
);

const proposals = computed<LandProposal[]>(
  () =>
    data.value?.pages.flatMap((page) =>
      page.member.map((proposal) => ({
        uuid: proposal.id,
        title: proposal.title,
        description: proposal.description,
        surface: proposal.surfaceToShare ?? 0,
        altitude: proposal.altitude ?? 0,
        city: proposal.city,
        image: PLACEHOLDER_IMAGE,
      })),
    ) ?? [],
);

const favorites = ref(new Set<string>());

function toggleFavorite(uuid: string) {
  if (favorites.value.has(uuid)) {
    favorites.value.delete(uuid);
  } else {
    favorites.value.add(uuid);
  }
}
</script>

<style lang="css" scoped></style>
