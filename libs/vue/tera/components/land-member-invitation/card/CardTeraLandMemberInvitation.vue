<template>
  <Card
    class="flex flex-row items-center justify-between gap-2 p-4"
    hoverable
  >
    <div class="flex flex-col gap-1">
      <p
        v-if="landMemberInvitation.email"
        class="font-medium"
      >
        {{ landMemberInvitation.email }}
      </p>
      <template v-if="variant === VARIANT.ForUser">
        <small class="opacity-80">{{ t('invite_sentence.prefix') }}</small>
        <BaseHeading
          v-if="landMemberInvitation.land?.name"
          variant="h3"
          >{{ landMemberInvitation.land.name }}</BaseHeading
        >
        <small
          v-if="variant === VARIANT.ForUser"
          class="opacity-80"
          >{{ t('invite_sentence.suffix') }}
        </small>
      </template>

      <div
        v-if="landMemberInvitation.landRoles"
        class="flex flex-row gap-2"
      >
        <BadgeTeraLandRole
          v-for="landRole in landMemberInvitation.landRoles"
          :key="landRole.id"
          :land-role="landRole"
        />
      </div>
    </div>
    <BadgeTeraLandMemberInvitation
      v-if="landMemberInvitation.state"
      :state="landMemberInvitation.state"
    />
    <div class="flex flex-row gap-2">
      <DialogTeraLandMemberInvitationDelete
        v-if="variant === VARIANT.Settings && landMemberInvitation"
        :land-member-invitation="landMemberInvitation"
      >
        <Button
          variant="negative"
          size="sm"
          @click.stop
        >
          <template #icon>
            <IconTrash />
          </template>
        </Button>
      </DialogTeraLandMemberInvitationDelete>
      <template v-if="variant === VARIANT.ForUser">
        <Button
          variant="positive"
          size="sm"
          @click="accept"
        >
          <template #icon>
            <IconCheck />
          </template>
        </Button>
        <Button
          variant="negative"
          size="sm"
          @click="refuse"
        >
          <template #icon>
            <IconTimes />
          </template> </Button
      ></template>
    </div>
  </Card>
</template>

<script setup lang="ts">
import Card from '@lychen/vue-components-core/card/Card.vue';
import BadgeTeraLandRole from '../../land-role/badge/BadgeTeraLandRole.vue';
import DialogTeraLandMemberInvitationDelete from '../dialogs/delete/DialogTeraLandMemberInvitationDelete.vue';
import Button from '@lychen/vue-components-core/button/Button.vue';
import { VARIANT, type Variant } from '.';
import BadgeTeraLandMemberInvitation from '../badge/BadgeTeraLandMemberInvitation.vue';
import type { LandMemberInvitation } from '@lychen/typescript-front-model-business/land/LandMemberInvitation';
import type { WithRequired } from '@lychen/typescript-front-model-business/WithRequired';
import { defineAsyncComponent } from 'vue';
import { useI18nExtended } from '@lychen/vue-i18n/composables/useI18nExtended';
import { TRANSLATION_KEY, messages } from './i18n';
import { useLandMemberInvitationLabels } from '@lychen/vue-tera/composables/use-land-member-invitation-labels/useLandMemberInvitationLabels';
import { useAcceptLandMemberInvitation } from '@lychen/vue-tera-api/endpoint/land-member-invitation/accept-land-member-invitation';
import { useRefuseLandMemberInvitation } from '@lychen/vue-tera-api/endpoint/land-member-invitation/refuse-land-member-invitation';
import { toast } from '@lychen/vue-components-core/toast';
import IconTimes from '@lychen/vue-icons/IconTimes.vue';
import IconTrash from '@lychen/vue-icons/IconTrash.vue';
import IconCheck from '@lychen/vue-icons/IconCheck.vue';

const BaseHeading = defineAsyncComponent(
  () => import('@lychen/vue-components-app/base-heading/BaseHeading.vue'),
);

const { variant = VARIANT.Settings, landMemberInvitation } = defineProps<{
  variant?: Variant;
  landMemberInvitation: WithRequired<LandMemberInvitation, 'id'>;
}>();

const { t } = useI18nExtended({ messages, rootKey: TRANSLATION_KEY, prefixed: true });

const { t: tLandMemberInvitation } = useLandMemberInvitationLabels();

const { mutateAsync: acceptInvitation } = useAcceptLandMemberInvitation();
const { mutateAsync: refuseInvitation } = useRefuseLandMemberInvitation();

// Awaited, not given to mutate(): the composables refetch the user's invitations, which drops this
// one, hence this card, and mutate() skips its callbacks once the card is gone.
async function accept() {
  try {
    await acceptInvitation(landMemberInvitation.id);
    toast({
      title: tLandMemberInvitation('action.accept.success.message'),
      variant: 'positive',
    });
  } catch (error) {
    toast({
      title: tLandMemberInvitation('action.accept.error.message'),
      description: error instanceof Error ? error.message : undefined,
      variant: 'negative',
    });
  }
}

async function refuse() {
  try {
    await refuseInvitation(landMemberInvitation.id);
    toast({
      title: tLandMemberInvitation('action.refuse.success.message'),
      variant: 'positive',
    });
  } catch (error) {
    toast({
      title: tLandMemberInvitation('action.refuse.error.message'),
      description: error instanceof Error ? error.message : undefined,
      variant: 'negative',
    });
  }
}
</script>
