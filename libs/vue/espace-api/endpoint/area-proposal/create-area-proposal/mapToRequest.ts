import type { ApiAreaProposalsPostData } from '@lychen/typescript-espace-api-sdk/generated/espace-api';
import { withoutUndefined } from '@lychen/typescript-api-mapping/mapping';
import type { AreaProposalCreateInput } from '@lychen/typescript-front-model-business/area/AreaProposal';

/** The request, from the front's input, under the API's names. */
export function mapToRequest(
  input: AreaProposalCreateInput,
): Omit<ApiAreaProposalsPostData, 'url'> {
  return {
    body: withoutUndefined({
      uuid: input.id,
      title: input.title,
      description: input.description,
      surfaceTotal: input.surfaceTotal,
      surfaceToShare: input.surfaceToShare,
      city: input.city,
      altitude: input.altitude,
      activities: input.activityCodes ?? [],
      postalCode: input.postalCode,
      areaType: input.areaType,
      waterAccess: input.waterAccess,
      toolsAvailable: input.toolsAvailable,
      storageAvailable: input.storageAvailable,
      accessibleForReducedMobility: input.accessibleForReducedMobility,
      sunExposure: input.sunExposure,
      soilType: input.soilType,
      rules: input.rules,
      compensation: input.compensation,
      availableFrom: input.availableFrom,
      availableUntil: input.availableUntil,
    }),
  };
}
