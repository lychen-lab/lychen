import type { LandMemberInvitationState } from '@lychen/typescript-front-model-business/land/LandMemberInvitation';
import type { LandMemberPermission } from '@lychen/typescript-front-model-business/land/LandMemberPermission';
import type { LandProposalState } from '@lychen/typescript-front-model-business/land/LandProposal';
import type { LandTaskState } from '@lychen/typescript-front-model-business/land/LandTask';
import type {
  LandMemberInvitationJsonld,
  LandProposalJsonld,
  LandRoleJsonld,
  LandTaskJsonld,
} from '@lychen/typescript-tera-api-sdk/generated/tera-api';

// Holds the codes of the front's model (LAND_TASK_STATE…) to the API's: each one has exactly
// the values of its generated union. Nothing imports this file, its type-check is the point:
// once the SDK is regenerated, a value the API added or removed fails here ("Type '"blocked"'
// does not satisfy the constraint 'never'") until front-model-business follows.

/** The values only one side knows: never, when both have the same. */
type Drift<Front extends string, Api extends string> = Exclude<Front, Api> | Exclude<Api, Front>;

type None<Value extends never> = Value;

export type LandMemberInvitationStateDrift = None<
  Drift<LandMemberInvitationState, NonNullable<LandMemberInvitationJsonld['state']>>
>;

// A role's `permissions` is a list: one permission is an item of it.
export type LandMemberPermissionDrift = None<
  Drift<LandMemberPermission, NonNullable<LandRoleJsonld['permissions']>[number]>
>;

export type LandProposalStateDrift = None<
  Drift<LandProposalState, NonNullable<LandProposalJsonld['state']>>
>;

export type LandTaskStateDrift = None<Drift<LandTaskState, NonNullable<LandTaskJsonld['state']>>>;
