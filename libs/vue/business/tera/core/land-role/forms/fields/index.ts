// A role FormFieldTeraLandRole holds: its uuid, which the forms send, and its name, which it shows.
// Only that, so that a form tells a selection put back as it was from a changed one.
export interface LandRoleOption {
  uuid: string;
  name: string;
}

/** The options the field offers: the roles of the land. */
export function toLandRoleOptions(
  landRoles: { uuid: string; name?: string | null }[] | undefined,
): LandRoleOption[] {
  return (landRoles ?? []).map(({ uuid, name }) => ({ uuid, name: name ?? '' }));
}

/**
 * The default selection of an update form: the roles of a member or an invitation, whose uuids and
 * names the API gives as two lists in the same order.
 */
export function toSelectedLandRoleOptions({
  landRoles,
  landRoleNames,
}: {
  landRoles?: string[] | null;
  landRoleNames?: string[] | null;
}): LandRoleOption[] {
  return (landRoles ?? []).map((uuid, index) => ({ uuid, name: landRoleNames?.[index] ?? '' }));
}
