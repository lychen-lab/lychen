import type { LandMemberPermission } from '../../../permission/immutable/landMemberPermission';
import { computed, type Ref } from 'vue';
import { LAND_GUARD_STRATEGY, type LandGuardStrategy } from '.';

export function useLandGuard(
  landMember:
    Ref<{ owner?: boolean | null; permissions?: string[] | null } | undefined> | undefined,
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
    const granted = landMember.value.permissions ?? [];
    if (strategy === 'unanimous') {
      return permissions.every((permission) => granted.includes(permission));
    } else if (strategy === 'affirmative') {
      return permissions.some((permission) => granted.includes(permission));
    }
    return false;
  });

  return { allowed };
}
