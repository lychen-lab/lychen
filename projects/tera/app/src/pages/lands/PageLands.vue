<template>
  <SectionWithTitle>
    <template #title>
      <DivWithBackgroundImg
        :background-image="bannerImg"
        overlay
        overlay-class="bg-gradient-to-tr from-secondary-container to-secondary-container/30"
        class="flex flex-col justify-between gap-4 rounded-xl px-10 py-20 md:flex-row md:py-30"
      >
        <div class="z-10 flex flex-col gap-8 md:flex-row md:items-center md:justify-between">
          <div class="flex flex-col gap-1">
            <BaseHeading class="z-10 text-on-secondary-container">{{ t('title') }} </BaseHeading>
            <p
              v-if="lands?.totalItems"
              class="font-medium text-on-secondary-container opacity-80"
            >
              {{ t('sub_title', lands.totalItems) }}
            </p>
          </div>
        </div>
        <div class="z-10 flex flex-col gap-4 md:flex-row md:items-center">
          <div>
            <DialogTeraLandCreate>
              <Button
                :label="t('add_land')"
                size="sm"
              >
                <template #icon>
                  <IconPlus />
                </template>
              </Button>
            </DialogTeraLandCreate>
          </div>
          <div>
            <RouterLink :to="RoutePageCoGardening">
              <Button
                :label="t('search_land')"
                size="sm"
              >
                <template #icon>
                  <IconSearch />
                </template>
              </Button>
            </RouterLink>
          </div>
        </div>
      </DivWithBackgroundImg>
    </template>
    <div class="flex flex-col gap-4">
      <div class="flex flex-row items-center justify-between">
        <div class="flex flex-row items-center gap-2"></div>
      </div>

      <div
        v-if="lands?.member || landMemberInvitations?.member"
        class="grid auto-rows-(--grid-rows-fluid) grid-cols-(--grid-fluid) gap-8"
      >
        <template v-if="landMemberInvitations?.member">
          <CardTeraLandMemberInvitation
            v-for="landMemberInvitation in landMemberInvitations.member"
            :key="landMemberInvitation['@id']"
            :land-member-invitation="landMemberInvitation"
            :variant="VARIANT.ForUser"
            :hoverable="false"
            class="border-0 bg-linear-to-tr from-surface-container to-secondary-container outline outline-offset-4 outline-secondary-container/40"
          />
        </template>
        <template v-if="lands?.member">
          <RouterLink
            v-for="land in lands.member"
            :key="land.id"
            :to="{ name: RoutePageLandDashboard.name, params: { landUuid: land.id } }"
          >
            <CardTeraLand
              :name="land.name"
              :altitude="land.altitude"
              :surface="land.surface"
              :number-of-area="land.landAreaIds.length"
              :number-of-member="land.landMemberIds.length"
            />
          </RouterLink>
        </template>
      </div>
    </div>
  </SectionWithTitle>
</template>

<script lang="ts" setup>
import bannerImg from './assets/banner.webp';
import CardTeraLand from '@lychen/vue-tera/components/land/card/CardTeraLand.vue';
import { RoutePageLandDashboard } from '@/pages/land/dashboard';
import Button from '@lychen/vue-components-core/button/Button.vue';
import { useQuery } from '@tanstack/vue-query';
import SectionWithTitle from '@lychen/vue-components-app/section-with-title/SectionWithTitle.vue';
import { useEventBus } from '@vueuse/core';
import { defineAsyncComponent } from 'vue';
import DialogTeraLandCreate from '@lychen/vue-tera/components/land/dialogs/create/DialogTeraLandCreate.vue';
import BaseHeading from '@lychen/vue-components-app/base-heading/BaseHeading.vue';
import { messages, TRANSLATION_KEY } from './i18n';
import { useI18nExtended } from '@lychen/vue-i18n/composables/useI18nExtended';
import { useTeraApi } from '@lychen/vue-tera-api/client/useTeraApi';
import { useGetLands } from '@lychen/vue-tera-api/endpoint/land/get-lands';
import CardTeraLandMemberInvitation from '@lychen/vue-tera/components/land-member-invitation/card/CardTeraLandMemberInvitation.vue';
import { useZitadelAuth } from '@lychen/vue-zitadel/useZitadelAuth';
import { VARIANT } from '@lychen/vue-tera/components/land-member-invitation/card';
import {
  landMemberInvitationAcceptSucceededEvent,
  landMemberInvitationRefuseSucceededEvent,
} from '@lychen/vue-tera/events/LandMemberInvitationEvents';
import { LAND_MEMBER_INVITATION_STATE } from '@lychen/typescript-front-model-business/land/LandMemberInvitation';
import { RoutePageCoGardening } from '../co-gardening/dashboard';
import IconPlus from '@lychen/vue-icons/IconPlus.vue';
import IconSearch from '@lychen/vue-icons/IconSearch.vue';

const DivWithBackgroundImg = defineAsyncComponent(
  () => import('@lychen/vue-components-extra/div-with-background-img/DivWithBackgroundImg.vue'),
);

const { t } = useI18nExtended({ messages, rootKey: TRANSLATION_KEY, prefixed: true });

// Refetched on its own when a land is created, changed or deleted (the land endpoints'
// default onSuccess).
const { data: lands, refetch } = useGetLands();

const { api } = useTeraApi();

const zitadelAuth = useZitadelAuth();
const email = zitadelAuth.oidcAuth.userProfile.email;

const { data: landMemberInvitations, refetch: refetchLandMemberInvitations } = useQuery({
  queryKey: ['landMemberInvitations'],
  queryFn: async () => {
    if (!email) {
      throw new Error('missing.email');
    }
    const response = await api.apiLandMemberInvitationsbyEmailGetCollection({
      query: {
        email,
        state: LAND_MEMBER_INVITATION_STATE.Pending,
      },
    });
    return response.data;
  },
});

const { on: onLandMemberInvitationAccept } = useEventBus(landMemberInvitationAcceptSucceededEvent);
const { on: onLandMemberInvitationRefuse } = useEventBus(landMemberInvitationRefuseSucceededEvent);

onLandMemberInvitationAccept(() => {
  refetch();
  refetchLandMemberInvitations();
});

onLandMemberInvitationRefuse(() => {
  refetch();
  refetchLandMemberInvitations();
});
</script>

<style lang="css" scoped></style>
