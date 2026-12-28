<template>
  <Container
    class="flex flex-col items-start gap-6"
    data-listings
  >
    <div class="flex w-full flex-col gap-2 md:flex-row md:items-end md:justify-between">
      <div class="flex flex-col gap-1">
        <Title variant="h2">{{ t('title') }}</Title>
        <Paragraph
          v-if="data"
          data-count
          >{{ t('count', data.totalItems ?? 0) }}</Paragraph
        >
      </div>
      <a
        v-if="proposals.length"
        :href="links.findSpace.href"
        :target="links.findSpace.target"
        class="text-sm underline"
        >{{ t('see_all') }}</a
      >
    </div>

    <ul
      v-if="proposals.length"
      class="grid w-full grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3"
    >
      <li
        v-for="proposal in proposals"
        :key="proposal.uuid"
      >
        <RouterLink :to="{ name: ROUTE_SPACE.name, query: { id: proposal.uuid } }">
          <LandProposalCard
            :proposal="proposal"
            :image="proposal.photo?.url ?? fallbackImage"
            clickable
            display-city
          />
        </RouterLink>
      </li>
    </ul>
    <div
      v-else-if="data || isError"
      class="flex flex-col items-start gap-3"
    >
      <Paragraph data-state>{{ isError ? t('unavailable') : t('empty') }}</Paragraph>
      <a
        :href="links.proposeSpace.href"
        :target="links.proposeSpace.target"
      >
        <Button>{{ t('propose') }}</Button>
      </a>
    </div>
    <!-- Prerendered without the API: nothing made up, the same in the browser until it answers. -->
    <p
      v-else
      role="status"
      class="text-sm opacity-70"
    >
      {{ t('loading') }}
    </p>
  </Container>
</template>

<script setup lang="ts">
import { computed } from 'vue';
import { RouterLink } from 'vue-router';
import { useGetPublicAreaProposals } from '@lychen/vue-business-espace-api/endpoints/public-area-proposal/get-public-area-proposals';
import LandProposalCard from '@lychen/vue-business-espace-core/area-proposal/components/card/LandProposalCard.vue';
import { Button } from '@lychen/vue-components-core/button';
import { Container } from '@lychen/vue-components-website/container';
import { Paragraph } from '@lychen/vue-components-website/paragraph';
import { Title } from '@lychen/vue-components-website/title';
import { useI18nExtended } from '@lychen/vue-i18n/composables/useI18nExtended';
import { useMounted } from '@/composables/useMounted';
import { useAppLinks } from '@/composables/useAppLinks';
import { ROUTE_SPACE } from '@/views/space';
import fallbackImage from '../assets/hero-market-garden.webp';
import { messages, TRANSLATION_KEY } from './i18n';

/** How many of the latest published proposals the home page shows. */
const LATEST = 6;

const { t } = useI18nExtended({ messages, rootKey: TRANSLATION_KEY, prefixed: true });
const links = useAppLinks();

const mounted = useMounted();
const { data, isError } = useGetPublicAreaProposals(
  { itemsPerPage: LATEST, 'order[createdAt]': 'desc' },
  { enabled: mounted },
);

const proposals = computed(() => data.value?.member ?? []);
</script>
