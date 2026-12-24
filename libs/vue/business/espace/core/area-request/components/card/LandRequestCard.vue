<template>
  <div
    class="flex max-w-[275px] min-w-[275px] flex-col gap-2 rounded-3xl border border-on-surface/5 bg-surface-container-low p-4 text-left"
    :data-uuid="request.uuid"
  >
    <div class="flex items-center gap-2">
      <Avatar v-if="avatarUrl">
        <AvatarImage :src="avatarUrl" />
      </Avatar>
      <p class="font-bold">{{ request.requesterFirstName }} {{ request.requesterLastName }}</p>
      <IconBadgeCheck
        v-if="isApproved"
        class="size-4 text-lime-500"
      />
    </div>
    <h3
      v-if="request.title"
      class="line-clamp-2 font-bold"
    >
      {{ request.title }}
    </h3>
    <p class="line-clamp-5 text-sm opacity-70">{{ request.description }}</p>
    <div class="flex items-center gap-2 text-xs">
      <div class="flex items-center gap-1">
        <IconSquareDashed class="size-4! text-lime-700 dark:text-lime-200" />
        {{ n(request.minimalSurfaceRequested ?? 0, 'square-meter') }}
      </div>
      <div
        v-if="request.city"
        class="flex items-center gap-1"
      >
        <IconMapPin class="size-4! text-lime-700 dark:text-lime-200" />
        {{ request.city }}
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { usePrefixedI18n } from '@lychen/vue-i18n/composables/useI18nExtended';
import IconSquareDashed from '@lychen/vue-icons/IconSquareDashed.vue';
import IconBadgeCheck from '@lychen/vue-icons/IconBadgeCheck.vue';
import IconMapPin from '@lychen/vue-icons/IconMapPin.vue';
import { Avatar, AvatarImage } from '@lychen/vue-components-core/avatar';

interface Props {
  request: {
    uuid: string;
    title?: string | null;
    description?: string | null;
    requesterFirstName?: string | null;
    requesterLastName?: string | null;
    minimalSurfaceRequested?: number | null;
    city?: string | null;
  };
  avatarUrl?: string;
  isApproved?: boolean;
}

defineProps<Props>();

const { n } = usePrefixedI18n();
</script>
