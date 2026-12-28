<template>
  <Container class="flex flex-col items-start gap-6 py-10">
    <RouterLink
      :to="{ name: ROUTE_HOME.name }"
      class="text-sm underline"
      >{{ t('back') }}</RouterLink
    >

    <article
      v-if="proposal"
      class="flex w-full flex-col gap-6"
      data-proposal
    >
      <LandProposalGallery
        :photos="proposal.photo ? [proposal.photo] : []"
        :title="proposal.title ?? ''"
        :placeholder="t('no_photo')"
      />
      <div class="flex flex-col gap-2">
        <Title variant="h1">{{ proposal.title }}</Title>
        <p
          v-if="place"
          class="opacity-70"
          data-place
        >
          {{ place }}
        </p>
        <p
          v-if="proposal.surfaceToShare"
          data-surface
        >
          {{ t('surface', { surface: n(proposal.surfaceToShare, 'square-meter') }) }}
        </p>
      </div>
      <Paragraph class="whitespace-pre-line">{{ proposal.description }}</Paragraph>
      <LandProposalCharacteristics :proposal="proposal" />
      <LandProposalRules :rules="proposal.rules" />
      <section class="flex flex-col items-start gap-3 rounded-2xl bg-surface-container p-6">
        <Title variant="h3">{{ t('contact_title') }}</Title>
        <Paragraph>{{ t('contact_hint') }}</Paragraph>
        <a
          :href="contact.href"
          :target="contact.target"
          data-contact
        >
          <Button>{{ t('contact') }}</Button>
        </a>
      </section>
    </article>
    <Paragraph
      v-else-if="isError || (mounted && !uuid)"
      data-state
      >{{ t('unavailable') }}</Paragraph
    >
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
import { RouterLink, useRoute } from 'vue-router';
import { useHead } from '@unhead/vue';
import { definePlace, useSchemaOrg } from '@unhead/schema-org/vue';
import { useGetPublicAreaProposal } from '@lychen/vue-business-espace-api/endpoints/public-area-proposal/get-public-area-proposal';
import LandProposalCharacteristics from '@lychen/vue-business-espace-core/area-proposal/components/characteristics/LandProposalCharacteristics.vue';
import LandProposalGallery from '@lychen/vue-business-espace-core/area-proposal/components/gallery/LandProposalGallery.vue';
import LandProposalRules from '@lychen/vue-business-espace-core/area-proposal/components/rules/LandProposalRules.vue';
import { Button } from '@lychen/vue-components-core/button';
import { Container } from '@lychen/vue-components-website/container';
import { Paragraph } from '@lychen/vue-components-website/paragraph';
import { Title } from '@lychen/vue-components-website/title';
import { useI18nExtended } from '@lychen/vue-i18n/composables/useI18nExtended';
import { useMounted } from '@/composables/useMounted';
import { useAppLinks } from '@/composables/useAppLinks';
import { ROUTE_HOME } from '@/views/home';
import { messages, TRANSLATION_KEY } from './i18n';

const { t, n } = useI18nExtended({ messages, rootKey: TRANSLATION_KEY, prefixed: true });
const links = useAppLinks();
const route = useRoute();

// Read in the browser only: the page is prerendered once, for every proposal.
const mounted = useMounted();
const uuid = computed(() => {
  const value = route.query.id;
  return mounted.value && typeof value === 'string' && value !== '' ? value : undefined;
});
const { data: proposal, isError } = useGetPublicAreaProposal(uuid);

const place = computed(() =>
  [proposal.value?.postalCode, proposal.value?.city].filter(Boolean).join(' '),
);
const contact = computed(() => links.value.contact(proposal.value?.uuid ?? ''));

// Not indexed for now: a proposal comes and goes, and its page is one URL for all of them
// (B3's choice). The sitemap leaves it out (libs/vite/ssg, isIndexable).
useHead({
  title: () => proposal.value?.title ?? t('title'),
  meta: [{ name: 'robots', content: 'noindex' }],
});
useSchemaOrg([
  definePlace({
    name: () => proposal.value?.title ?? t('title'),
    // Each field resolves on its own: schema.org's definers take no getter of a whole object.
    address: {
      addressLocality: () => proposal.value?.city,
      postalCode: () => proposal.value?.postalCode,
      addressCountry: 'FR',
    },
  }),
]);
</script>
