<template>
  <div
    class="text-on-surface-container flex flex-row items-center justify-between gap-4 rounded-3xl bg-surface-container-high p-4 active:bg-surface-container-highest"
  >
    <div class="flex flex-col gap-1 overflow-hidden">
      <BaseHeading
        class="truncate"
        variant="h3"
        >{{ landArea.name }}
      </BaseHeading>
      <BadgeTeraLandAreaKind
        :kind="landArea.kind"
        class="self-start"
      />
    </div>
  </div>
</template>

<script lang="ts" setup>
import type { LandArea } from '@lychen/typescript-front-model-business/land/LandArea';
import type { WithRequired } from '@lychen/typescript-front-model-business/WithRequired';
import type { Variant } from '.';
import BadgeTeraLandAreaKind from '../badges/kind/BadgeTeraLandAreaKind.vue';
import BaseHeading from '@lychen/vue-components-app/base-heading/BaseHeading.vue';

const { landArea } = defineProps<{
  landArea: WithRequired<LandArea, 'name'>;
  variant?: Variant;
}>();
</script>
