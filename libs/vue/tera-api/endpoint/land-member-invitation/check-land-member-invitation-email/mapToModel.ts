import type { LandMemberInvitationCheckEmailUnicityResponse } from '@lychen/typescript-tera-api-sdk/generated/tera-api';
import { required } from '@lychen/typescript-api-mapping/mapping';

/** Whether the email may still be invited to the land. */
export type Model = boolean;

/** The API's answer, as whether the email is free. */
export function mapToModel(data: LandMemberInvitationCheckEmailUnicityResponse): Model {
  return required(data.isUnique, 'email unicity check result');
}
