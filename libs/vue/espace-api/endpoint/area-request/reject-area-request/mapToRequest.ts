import type { ApiAreaRequestsUuidrejectPatchData } from '@lychen/typescript-espace-api-sdk/generated/espace-api';
import type { AreaRequestRejectInput } from '@lychen/typescript-front-model-business/area/AreaRequest';

export interface RejectAreaRequestVariables {
  id: string;
  input: AreaRequestRejectInput;
}

/** The request, from the front's input: the reason, which the API requires. */
export function mapToRequest({
  id,
  input,
}: RejectAreaRequestVariables): Omit<ApiAreaRequestsUuidrejectPatchData, 'url'> {
  return {
    path: { uuid: id },
    body: { rejectionReason: input.rejectionReason },
  };
}
