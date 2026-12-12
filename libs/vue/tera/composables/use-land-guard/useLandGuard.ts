import type { LandMemberPermission } from '@lychen/typescript-front-model-business/land/LandMemberPermission';
import type { LandMemberJsonld } from '@lychen/typescript-tera-api-sdk/generated/tera-api';
import { computed, type Ref } from 'vue';
import { LAND_GUARD_STRATEGY, type LandGuardStrategy } from '.';

export function useLandGuard(
  landMember: Ref<Pick<LandMemberJsonld, 'owner' | 'permissions'> | undefined> | undefined,
  permissions: LandMemberPermission[],
  strategy: LandGuardStrategy = LAND_GUARD_STRATEGY.Unanimous,
) {
  const allowed = computed(() => {
    if (!landMember || !landMember.value) {
      return false;
    }

    // An owner may do anything, whatever its roles.
    if (landMember.value.owner) {
      return true;
    }

    // Every permission the member's roles grant (`/api/land_members/me?land=`).
    const granted: string[] = landMember.value.permissions ?? [];
    if (strategy === 'unanimous') {
      return permissions.every((permission) => granted.includes(permission));
    } else if (strategy === 'affirmative') {
      return permissions.some((permission) => granted.includes(permission));
    }
    return false;
  });

  return { allowed };
}
