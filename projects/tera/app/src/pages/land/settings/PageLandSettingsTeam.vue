<template>
  <SectionSetting
    :title="t('tabs.team.members.title')"
    :description="t('tabs.team.members.description')"
  >
    <div
      v-if="landMembers && landUuid"
      class="flex flex-col gap-4"
    >
      <CardTeraLandMember
        v-if="owner"
        :land-member="owner"
        :hoverable="false"
      />
      <DialogTeraLandMemberUpdate
        v-for="item in landMembers.member.filter((item) => !item.owner)"
        :key="item.uuid"
        :land-member="item"
        :land-uuid="landUuid"
      >
        <CardTeraLandMember :land-member="item" />
      </DialogTeraLandMemberUpdate>
    </div>
  </SectionSetting>
  <SectionSetting
    :title="t('tabs.team.invitations.title')"
    :description="t('tabs.team.invitations.description')"
  >
    <template #subTitle>
      <DialogTeraLandMemberInvitationCreate
        v-if="landUuid"
        :land-uuid="landUuid"
      >
        <Button
          variant="outline"
          class="self-start"
          :label="tLandMemberInvitation('action.create.label')"
        >
          <template #icon><IconPlus /></template
        ></Button>
      </DialogTeraLandMemberInvitationCreate>
    </template>
    <div
      v-if="landMemberInvitations && landMemberInvitations.member.length !== 0 && landUuid"
      class="flex flex-col gap-4"
    >
      <DialogTeraLandMemberInvitationUpdate
        v-for="item in landMemberInvitations.member"
        :key="item.uuid"
        :land-member-invitation="item"
        :land-uuid="landUuid"
      >
        <CardTeraLandMemberInvitation :land-member-invitation="item" />
      </DialogTeraLandMemberInvitationUpdate>
    </div>
    <div
      v-else
      class="flex h-full flex-row items-center justify-center opacity-70"
    >
      {{ t('tabs.team.invitations.none') }}
    </div>
  </SectionSetting>
  <SectionSetting
    :title="t('tabs.team.roles.title')"
    :description="t('tabs.team.roles.description')"
  >
    <template #subTitle>
      <DialogTeraLandRoleCreate
        v-if="landUuid"
        :land-uuid="landUuid"
      >
        <Button
          variant="outline"
          class="self-start"
          :label="tLandRole('action.create.label')"
        >
          <template #icon><IconPlus /></template
        ></Button>
      </DialogTeraLandRoleCreate>
    </template>
    <div
      v-if="landRoles"
      class="flex flex-col gap-4"
    >
      <DialogTeraLandRoleUpdate
        v-for="item in landRoles.member"
        :key="item.uuid"
        :land-role="item"
      >
        <CardTeraLandRole :land-role="item" />
      </DialogTeraLandRoleUpdate>
    </div>
  </SectionSetting>
</template>

<script setup lang="ts">
import { SectionSetting } from '@lychen/vue-components-app/section-setting';

import { useI18nExtended } from '@lychen/vue-i18n/composables/useI18nExtended';
import { messages, TRANSLATION_KEY } from './i18n';
import { useLandRoleLabels } from '@lychen/vue-business-tera-core/land-role/i18n/useLandRoleLabels';
import { useLandMemberInvitationLabels } from '@lychen/vue-business-tera-core/land-member-invitation/i18n/useLandMemberInvitationLabels';
import { computed, inject } from 'vue';
import { INJECTION_KEY_LAND } from '@/layouts/land-layout';
import IconPlus from '@lychen/vue-icons/IconPlus.vue';
import Button from '@lychen/vue-components-core/button/Button.vue';
import CardTeraLandRole from '@lychen/vue-business-tera-core/land-role/components/card/CardTeraLandRole.vue';
import DialogTeraLandRoleCreate from '@lychen/vue-business-tera-core/land-role/components/dialogs/create/DialogTeraLandRoleCreate.vue';
import DialogTeraLandMemberInvitationCreate from '@lychen/vue-business-tera-core/land-member-invitation/components/dialogs/create/DialogTeraLandMemberInvitationCreate.vue';
import DialogTeraLandRoleUpdate from '@lychen/vue-business-tera-core/land-role/components/dialogs/update/DialogTeraLandRoleUpdate.vue';
import DialogTeraLandMemberInvitationUpdate from '@lychen/vue-business-tera-core/land-member-invitation/components/dialogs/update/DialogTeraLandMemberInvitationUpdate.vue';
import CardTeraLandMember from '@lychen/vue-business-tera-core/land-member/components/card/CardTeraLandMember.vue';
import DialogTeraLandMemberUpdate from '@lychen/vue-business-tera-core/land-member/components/dialogs/update/DialogTeraLandMemberUpdate.vue';
import CardTeraLandMemberInvitation from '@lychen/vue-business-tera-core/land-member-invitation/components/card/CardTeraLandMemberInvitation.vue';
import { useGetLandMembers } from '@lychen/vue-business-tera-api/endpoints/land-member/get-land-members';
import { useGetLandMemberInvitations } from '@lychen/vue-business-tera-api/endpoints/land-member-invitation/get-land-member-invitations';
import { useGetLandRoles } from '@lychen/vue-business-tera-api/endpoints/land-role/get-land-roles';

const land = inject(INJECTION_KEY_LAND);
const landUuid = computed(() => land?.value?.uuid);

const { t } = useI18nExtended({
  messages,
  rootKey: TRANSLATION_KEY,
  prefixed: true,
});

const { t: tLandRole } = useLandRoleLabels();

const { t: tLandMemberInvitation } = useLandMemberInvitationLabels();

// What the land's lists are filtered by, once it is known. They refetch on their own after a change
// (the default onSuccess of the composables the dialogs use).
const landFilter = computed(() => (landUuid.value ? { land: landUuid.value } : undefined));

const { data: landRoles } = useGetLandRoles(landFilter);
const { data: landMemberInvitations } = useGetLandMemberInvitations(landFilter);
const { data: landMembers } = useGetLandMembers(landFilter);

const owner = computed(() => landMembers.value?.member.find((item) => item.owner));
</script>
