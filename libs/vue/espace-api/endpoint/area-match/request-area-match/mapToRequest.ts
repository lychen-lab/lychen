import type { ApiAreaMatchesPostData } from '@lychen/typescript-espace-api-sdk/generated/espace-api';
import type { AreaMatchCreateInput } from '@lychen/typescript-front-model-business/area/AreaMatch';

/** The contact form's values, as espace-api's request. */
export function mapToRequest(input: AreaMatchCreateInput): Omit<ApiAreaMatchesPostData, 'url'> {
  return {
    body: {
      proposal: input.proposalId,
      request: input.requestId ?? null,
      introduction: input.introduction,
    },
  };
}
