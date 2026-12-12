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
import { useGetLand } from '@lychen/vue-tera-api/endpoint/land/get-land';
import { useQuery } from '@tanstack/vue-query';
import { computed, provide, watch } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { INJECTION_KEY_LAND, INJECTION_KEY_LAND_MEMBER } from './index';
import { BaseHeading } from '@lychen/vue-components-app/base-heading';

const route = useRoute();
const router = useRouter();
const { api } = useTeraApi();

// The route's land, fetched again when the route changes land, and refetched on its own once
// it is changed (useUpdateLand's default onSuccess). One it cannot load (gone, or not the
// user's) sends back to the dashboard at once, without retrying.
const { data: land, error } = useGetLand(() => route.params.landUuid as string | undefined, {
  retry: false,
});

watch(error, (failure) => {
  if (failure) {
    router.push(RoutePageDashboard);
  }
});

provide(INJECTION_KEY_LAND, land);

const landUuid = computed(() => land?.value?.id);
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
