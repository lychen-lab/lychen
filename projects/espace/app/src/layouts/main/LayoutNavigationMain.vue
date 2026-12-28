<template>
  <nav class="flex h-[70px] w-full flex-row justify-between bg-surface-container px-6">
    <LayoutNavigationItem
      :label="t('navigation.home')"
      :route-name="ROUTE_HOME.name"
    >
      <template #icon>
        <IconHouse />
      </template>
    </LayoutNavigationItem>
    <LayoutNavigationItem
      :label="t('navigation.proposals')"
      :route-name="ROUTE_LAND_PROPOSALS.name"
    >
      <template #icon>
        <IconFence />
      </template>
    </LayoutNavigationItem>
    <LayoutNavigationItem
      :label="t('navigation.requests')"
      :route-name="ROUTE_LAND_REQUESTS.name"
    >
      <template #icon>
        <IconSearch />
      </template>
    </LayoutNavigationItem>
    <LayoutNavigationItem
      :label="t('navigation.mine')"
      :route-name="ROUTE_MY_LAND_PROPOSALS.name"
    >
      <template #icon>
        <IconSprout />
      </template>
    </LayoutNavigationItem>
    <LayoutNavigationItem
      :label="t('navigation.my_requests')"
      :route-name="ROUTE_MY_LAND_REQUESTS.name"
    >
      <template #icon>
        <IconList />
      </template>
    </LayoutNavigationItem>
    <LayoutNavigationItem
      :label="t('navigation.favorites')"
      :route-name="ROUTE_FAVORITES.name"
    >
      <template #icon>
        <IconHeart />
      </template>
    </LayoutNavigationItem>
    <!-- Moderators only: the route checks the role too, and the API on every request. -->
    <LayoutNavigationItem
      v-if="isModerator"
      :label="t('navigation.moderation')"
      :route-name="ROUTE_MODERATION.name"
    >
      <template #icon>
        <IconShieldCheck />
      </template>
    </LayoutNavigationItem>
  </nav>
</template>

<script lang="ts" setup>
import LayoutNavigationItem from '@/layouts/main/LayoutNavigationItem.vue';
import IconHouse from '@lychen/vue-icons/IconHouse.vue';
import IconFence from '@lychen/vue-icons/IconFence.vue';
import IconHeart from '@lychen/vue-icons/IconHeart.vue';
import IconList from '@lychen/vue-icons/IconList.vue';
import IconSearch from '@lychen/vue-icons/IconSearch.vue';
import IconShieldCheck from '@lychen/vue-icons/IconShieldCheck.vue';
import { useIsModerator } from '@/composables/useModerator';
import IconSprout from '@lychen/vue-icons/IconSprout.vue';
import { useAppI18n } from '@/i18n';
import { ROUTE_HOME } from '@/views/home';
import { ROUTE_LAND_PROPOSALS } from '@/views/land-proposals';
import { ROUTE_LAND_REQUESTS } from '@/views/land-requests';
import { ROUTE_FAVORITES } from '@/views/favorites';
import { ROUTE_MODERATION } from '@/views/moderation';
import { ROUTE_MY_LAND_PROPOSALS } from '@/views/my-land-proposals';
import { ROUTE_MY_LAND_REQUESTS } from '@/views/my-land-requests';

const { t } = useAppI18n();
const isModerator = useIsModerator();
</script>
