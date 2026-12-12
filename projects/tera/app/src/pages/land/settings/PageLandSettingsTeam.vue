<template>
  <SectionSetting
    :title="t('tabs.team.members.title')"
    :description="t('tabs.team.members.description')"
  >
    <div
      v-if="landMembers && landId"
      class="flex flex-col gap-4"
    >
      <CardTeraLandMember
        v-if="owner"
        :land-member="owner"
        :hoverable="false"
      />
      <DialogTeraLandMemberUpdate
        v-for="item in landMembers.member.filter((item) => !item.owner)"
        :key="item.id"
        :land-member="item"
        :land-id="landId"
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
        v-if="landId"
        :land-id="landId"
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
      v-if="landMemberInvitations && landMemberInvitations.member.length !== 0 && landId"
      class="flex flex-col gap-4"
    >
      <DialogTeraLandMemberInvitationUpdate
        v-for="item in landMemberInvitations.member"
        :key="item.id"
        :land-member-invitation="item"
        :land-id="landId"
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
        v-if="landId"
        :land-id="landId"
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
        :key="item.id"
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
import { useLandRoleLabels } from '@lychen/vue-tera/composables/use-land-role-labels/useLandRoleLabels';
import { useLandMemberInvitationLabels } from '@lychen/vue-tera/composables/use-land-member-invitation-labels/useLandMemberInvitationLabels';
import { computed, inject } from 'vue';
import { INJECTION_KEY_LAND } from '@/layouts/land-layout';
import IconPlus from '@lychen/vue-icons/IconPlus.vue';
import Button from '@lychen/vue-components-core/button/Button.vue';
import CardTeraLandRole from '@lychen/vue-tera/components/land-role/card/CardTeraLandRole.vue';
import DialogTeraLandRoleCreate from '@lychen/vue-tera/components/land-role/dialogs/create/DialogTeraLandRoleCreate.vue';
import DialogTeraLandMemberInvitationCreate from '@lychen/vue-tera/components/land-member-invitation/dialogs/create/DialogTeraLandMemberInvitationCreate.vue';
import DialogTeraLandRoleUpdate from '@lychen/vue-tera/components/land-role/dialogs/update/DialogTeraLandRoleUpdate.vue';
import DialogTeraLandMemberInvitationUpdate from '@lychen/vue-tera/components/land-member-invitation/dialogs/update/DialogTeraLandMemberInvitationUpdate.vue';
import CardTeraLandMember from '@lychen/vue-tera/components/land-member/card/CardTeraLandMember.vue';
import DialogTeraLandMemberUpdate from '@lychen/vue-tera/components/land-member/dialogs/update/DialogTeraLandMemberUpdate.vue';
import CardTeraLandMemberInvitation from '@lychen/vue-tera/components/land-member-invitation/card/CardTeraLandMemberInvitation.vue';
import { useGetLandMembers } from '@lychen/vue-tera-api/endpoint/land-member/get-land-members';
import { useGetLandMemberInvitations } from '@lychen/vue-tera-api/endpoint/land-member-invitation/get-land-member-invitations';
import { useGetLandRoles } from '@lychen/vue-tera-api/endpoint/land-role/get-land-roles';

const land = inject(INJECTION_KEY_LAND);
const landId = computed(() => land?.value?.id);

const { t } = useI18nExtended({
  messages,
  rootKey: TRANSLATION_KEY,
  prefixed: true,
});

const { t: tLandRole } = useLandRoleLabels();

const { t: tLandMemberInvitation } = useLandMemberInvitationLabels();

// What the land's lists are filtered by, once it is known. They refetch on their own after a change
// (the default onSuccess of the composables the dialogs use).
const landFilter = computed(() => (landId.value ? { land: landId.value } : undefined));

const { data: landRoles } = useGetLandRoles(landFilter);
const { data: landMemberInvitations } = useGetLandMemberInvitations(landFilter);
const { data: landMembers } = useGetLandMembers(landFilter);

const owner = computed(() => landMembers.value?.member.find((item) => item.owner));
</script>
