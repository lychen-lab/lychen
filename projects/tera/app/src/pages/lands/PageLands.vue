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
        v-if="lands?.member || landMemberInvitations"
        class="grid auto-rows-(--grid-rows-fluid) grid-cols-(--grid-fluid) gap-8"
      >
        <template v-if="landMemberInvitations">
          <CardTeraLandMemberInvitation
            v-for="landMemberInvitation in landMemberInvitations.member"
            :key="landMemberInvitation.uuid"
            :land-member-invitation="landMemberInvitation"
            :variant="VARIANT.ForUser"
            :hoverable="false"
            class="border-0 bg-linear-to-tr from-surface-container to-secondary-container outline outline-offset-4 outline-secondary-container/40"
          />
        </template>
        <template v-if="lands?.member">
          <RouterLink
            v-for="land in lands.member"
            :key="land.uuid"
            :to="{ name: RoutePageLandDashboard.name, params: { landUuid: land.uuid } }"
          >
            <CardTeraLand
              :name="land.name"
              :altitude="land.altitude"
              :surface="land.surface"
              :number-of-area="land.landAreas?.length"
              :number-of-member="land.landMembers?.length"
            />
          </RouterLink>
        </template>
      </div>
    </div>
  </SectionWithTitle>
</template>

<script lang="ts" setup>
import bannerImg from './assets/banner.webp';
import CardTeraLand from '@lychen/vue-business-tera-core/land/components/card/CardTeraLand.vue';
import { RoutePageLandDashboard } from '@/pages/land/dashboard';
import Button from '@lychen/vue-components-core/button/Button.vue';
import SectionWithTitle from '@lychen/vue-components-app/section-with-title/SectionWithTitle.vue';
import { defineAsyncComponent } from 'vue';
import DialogTeraLandCreate from '@lychen/vue-business-tera-core/land/components/dialogs/create/DialogTeraLandCreate.vue';
import BaseHeading from '@lychen/vue-components-app/base-heading/BaseHeading.vue';
import { messages, TRANSLATION_KEY } from './i18n';
import { useI18nExtended } from '@lychen/vue-i18n/composables/useI18nExtended';
import { useGetLands } from '@lychen/vue-business-tera-api/endpoints/land/get-lands';
import { useGetLandMemberInvitationsByEmail } from '@lychen/vue-business-tera-api/endpoints/land-member-invitation/get-land-member-invitations-by-email';
import CardTeraLandMemberInvitation from '@lychen/vue-business-tera-core/land-member-invitation/components/card/CardTeraLandMemberInvitation.vue';
import { useZitadelAuth } from '@lychen/vue-zitadel/useZitadelAuth';
import { VARIANT } from '@lychen/vue-business-tera-core/land-member-invitation/components/card';
import { LAND_MEMBER_INVITATION_STATE } from '@lychen/vue-business-tera-core/land-member-invitation/immutable/landMemberInvitationState';
import { RoutePageCoGardening } from '../co-gardening/dashboard';
import IconPlus from '@lychen/vue-icons/IconPlus.vue';
import IconSearch from '@lychen/vue-icons/IconSearch.vue';

const DivWithBackgroundImg = defineAsyncComponent(
  () => import('@lychen/vue-components-extra/div-with-background-img/DivWithBackgroundImg.vue'),
);

const { t } = useI18nExtended({ messages, rootKey: TRANSLATION_KEY, prefixed: true });

// Refetched on its own when a land is created, changed or deleted, or when the user joins or
// leaves one (the endpoints' default onSuccess).
const { data: lands } = useGetLands();

const zitadelAuth = useZitadelAuth();
const email = zitadelAuth.oidcAuth.userProfile.email;

const { data: landMemberInvitations } = useGetLandMemberInvitationsByEmail(
  email ? { email, state: LAND_MEMBER_INVITATION_STATE.Pending } : undefined,
);
</script>

<style lang="css" scoped></style>
