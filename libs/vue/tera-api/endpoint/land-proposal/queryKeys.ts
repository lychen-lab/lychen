import type {
  ApiLandProposalsGetCollectionData,
  LandProposalCollectionPublicData,
} from '@lychen/typescript-tera-api-sdk/generated/tera-api';
import { createResourceQueryKeys } from '@lychen/vue-api-query/queryKeys';

// A land's own list of proposals: its filters stay undefined while the land is not known yet.
const keys = createResourceQueryKeys<ApiLandProposalsGetCollectionData['query'] | undefined>(
  'tera',
  'land-proposal',
);

export const landProposalKeys = {
  ...keys,
  /**
   * The published proposals of the lands the user is not a member of. Under `lists()`, so that
   * whatever refetches the lists (a mutation's upkeep) refetches them too.
   */
  public: (filters: LandProposalCollectionPublicData['query']) =>
    [...keys.lists(), 'public', filters] as const,
};
