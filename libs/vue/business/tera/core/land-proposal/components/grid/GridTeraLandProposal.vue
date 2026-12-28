<template>
  <div
    v-if="landProposals"
    class="flex flex-col gap-4"
  >
    <div
      v-for="landProposal in landProposals"
      :key="landProposal.uuid"
    >
      <DialogTeraLandProposalView
        :title="landProposal.title"
        :description="landProposal.description"
        :sharing-conditions="landProposal.sharingConditions"
      >
        <CardTeraLandProposal
          :title="landProposal.title"
          :land-name="landProposal.landName"
          :land-altitude="landProposal.landAltitude"
          :land-surface="landProposal.landSurface"
          :land-city="landProposal.landCity"
          :expiration-date="landProposal.expirationDate"
          :sharing-conditions="landProposal.sharingConditions"
          :preferred-interaction-mode="landProposal.preferredInteractionMode"
        />
      </DialogTeraLandProposalView>
    </div>
  </div>

  <div v-else>
    <div
      v-if="status === 'pending'"
      class="flex flex-row items-center gap-4"
    >
      <IconLoaderCircle />
      Recherche en cours
    </div>
    <div v-else>No land proposals found.</div>
  </div>
</template>

<script setup lang="ts">
import CardTeraLandProposal from '../card/CardTeraLandProposal.vue';
import DialogTeraLandProposalView from '../dialogs/view/DialogTeraLandProposalView.vue';

import type { QueryStatus } from '@tanstack/vue-query';
import IconLoaderCircle from '@lychen/vue-icons/IconLoaderCircle.vue';

defineProps<{
  landProposals?: {
    uuid: string;
    title?: string | null;
    description?: { [key: string]: unknown } | null;
    landName?: string | null;
    landAltitude?: number | null;
    landSurface?: number | null;
    landCity?: string | null;
    expirationDate?: string | null;
    sharingConditions?: string[] | null;
    preferredInteractionMode?: string | null;
  }[];
  status: QueryStatus;
}>();
</script>
