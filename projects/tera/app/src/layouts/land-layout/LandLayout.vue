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
import { useGetLand } from '@lychen/vue-business-tera-api/endpoints/land/get-land';
import { useGetMyLandMember } from '@lychen/vue-business-tera-api/endpoints/land-member/get-my-land-member';
import { provide, watch } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { INJECTION_KEY_LAND, INJECTION_KEY_LAND_MEMBER } from './index';
import { BaseHeading } from '@lychen/vue-components-app/base-heading';

const route = useRoute();
const router = useRouter();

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

const { data: landMember } = useGetMyLandMember(() => land.value?.uuid);

provide(INJECTION_KEY_LAND_MEMBER, landMember);
</script>

<style lang="css" scoped></style>
