import type {
  LandAreaKind,
  LandAreaState,
} from '@lychen/typescript-front-model-business/land/LandArea';
import type { LandInteractionMode } from '@lychen/typescript-front-model-business/land/LandInteractionMode';
import type { LandMemberInvitationState } from '@lychen/typescript-front-model-business/land/LandMemberInvitation';
import type { LandMemberPermission } from '@lychen/typescript-front-model-business/land/LandMemberPermission';
import type { LandProposalState } from '@lychen/typescript-front-model-business/land/LandProposal';
import type { LandRequestState } from '@lychen/typescript-front-model-business/land/LandRequest';
import type { LandSharingCondition } from '@lychen/typescript-front-model-business/land/LandSharingCondition';
import type { LandTaskState } from '@lychen/typescript-front-model-business/land/LandTask';
import type {
  LandAreaJsonld,
  LandAreaLandAreaPost,
  LandMemberInvitationJsonld,
  LandProposalJsonld,
  LandRequestJsonld,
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

// The API reads an area's `kind` back as any string: only its requests list the values.
export type LandAreaKindDrift = None<
  Drift<LandAreaKind, NonNullable<LandAreaLandAreaPost['kind']>>
>;

export type LandAreaStateDrift = None<Drift<LandAreaState, NonNullable<LandAreaJsonld['state']>>>;

// Proposals and requests share their interaction modes and their sharing conditions.
export type LandInteractionModeDrift = None<
  | Drift<LandInteractionMode, NonNullable<LandProposalJsonld['preferredInteractionMode']>>
  | Drift<LandInteractionMode, NonNullable<LandRequestJsonld['preferredInteractionMode']>>
>;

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

export type LandRequestStateDrift = None<
  Drift<LandRequestState, NonNullable<LandRequestJsonld['state']>>
>;

export type LandSharingConditionDrift = None<
  | Drift<LandSharingCondition, NonNullable<LandProposalJsonld['sharingConditions']>[number]>
  | Drift<LandSharingCondition, NonNullable<LandRequestJsonld['sharingConditions']>[number]>
>;

export type LandTaskStateDrift = None<Drift<LandTaskState, NonNullable<LandTaskJsonld['state']>>>;
