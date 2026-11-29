<template>
  <Teleport
    defer
    to="#breadcrumb"
  >
    <BaseHeading
      v-if="land"
      variant="h3"
      >{{ land.name }}</BaseHeading
    >
  </Teleport>
  <RouterView />
</template>

<script lang="ts" setup>
import { RoutePageDashboard } from '@/pages/dashboard';
import { useTeraApi } from '@lychen/vue-tera-api/client/useTeraApi';
import { useQuery } from '@tanstack/vue-query';
import { computed, provide, watch } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { INJECTION_KEY_LAND, INJECTION_KEY_LAND_MEMBER } from './index';
import { landPatchSucceededEvent } from '@lychen/vue-tera/events/LandEvents';
import { useEventBus } from '@vueuse/core';
import { BaseHeading } from '@lychen/vue-components-app/base-heading';

const route = useRoute();
const router = useRouter();
const { api } = useTeraApi();

const { data: land, refetch } = useQuery({
  queryKey: ['land'],
  queryFn: async () => {
    try {
      const response = await api.apiLandsUuidGet({
        path: { uuid: route.params.landUuid as string },
      });
      return response.data;
    } catch {
      router.push(RoutePageDashboard);
      return Promise.reject(new Error('Failed to fetch land data'));
    }
  },
  enabled: !!route.params.landUuid,
});

provide(INJECTION_KEY_LAND, land);

const { on } = useEventBus(landPatchSucceededEvent);

on(() => {
  refetch();
});

watch(
  () => route.params.landUuid,
  () => {
    refetch();
  },
);

const landUuid = computed(() => land?.value?.uuid);
const enabled = computed(() => !!landUuid.value);

const { data: landMember } = useQuery({
  queryKey: ['landMember', landUuid],
  queryFn: async () => {
    if (!landUuid.value) {
      throw new Error('missing.uuid');
    }
    const response = await api.landMemberMe({
      query: { land: landUuid.value },
    });
    return response.data;
  },
  enabled,
});

provide(INJECTION_KEY_LAND_MEMBER, landMember);
</script>

<style lang="css" scoped></style>
