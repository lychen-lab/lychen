/**
 * The claim in which Zitadel gives the roles the user holds in the project that asked for them,
 * with the scope `urn:zitadel:iam:org:projects:roles` (which `createZITADELAuth` requests).
 */
export const PROJECT_ROLES_CLAIM = 'urn:zitadel:iam:org:project:roles';

/** The same roles, under a claim that names the project: `urn:zitadel:iam:org:project:{id}:roles`. */
export function projectRolesClaim(projectResourceId: string): string {
  return `urn:zitadel:iam:org:project:${projectResourceId}:roles`;
}

/**
 * The keys of the roles a user profile (the ID token's and userinfo's claims) holds. Zitadel
 * gives a role as `{ [roleKey]: { [orgId]: orgDomain } }`, the roles of every organization
 * that grants them merged: the APIs read the same claim and copy these keys as they are
 * (ZitadelUserProvider), so the front knows a role by the same key as the API.
 */
export function readRoles(profile: object, projectResourceId?: string): string[] {
  const claims = profile as Record<string, unknown>;
  const keys = new Set<string>();

  for (const claim of [
    PROJECT_ROLES_CLAIM,
    ...(projectResourceId ? [projectRolesClaim(projectResourceId)] : []),
  ]) {
    // An object of roles, or (as @zitadel/vue also reads it) a list of such objects.
    const value = claims[claim];
    for (const roles of Array.isArray(value) ? value : [value]) {
      if (typeof roles === 'object' && roles !== null && !Array.isArray(roles)) {
        Object.keys(roles).forEach((key) => keys.add(key));
      }
    }
  }

  return [...keys];
}
