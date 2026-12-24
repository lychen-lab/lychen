import type {
  ApiAreaProposalsGetCollectionData,
  ApiAreaProposalsGetCollectionResponse,
} from '@lychen/typescript-espace-api-sdk/generated/espace-api';
import type { ListRules } from '@lychen/vue-api-query/mercure/listChanges';
import type { MercureMatcher } from '@lychen/vue-api-query/mercure/useMercure';

type AreaProposal = ApiAreaProposalsGetCollectionResponse['member'][number];
type Filters = NonNullable<ApiAreaProposalsGetCollectionData['query']>;

/** The one state whose proposals the API lists to everyone. */
const PUBLISHED: Filters['place'] = 'published';

/** Every proposal: the hub's token gives no narrower topic. */
export const LIVE_LIST_MATCHERS: MercureMatcher[] = [
  { match: '/api/area_proposals/:uuid', matchType: 'urlpattern' },
];

/**
 * What the list these filters select holds, in which order, as the API decides it (the filters
 * of the AreaProposal resource, AreaVisibilityExtension): keep them in step.
 */
export function listRules(filters: Filters = {}): ListRules<AreaProposal> {
  const { place, city, activity, 'order[createdAt]': order } = filters;
  // `mine`, or a filter on several values: the front does not evaluate them.
  const hasOtherFilters =
    Boolean(filters.mine) ||
    Object.entries(filters).some(([name, value]) => name.endsWith('[]') && value !== undefined);

  return {
    matches(proposal) {
      if (
        (place && proposal.place !== place) ||
        (city && !proposal.city?.toLowerCase().includes(city.toLowerCase())) ||
        (activity && !proposal.activities?.includes(activity))
      ) {
        return false;
      }
      // The hub pushes every proposal, but the API lists the published ones alone to everyone.
      return !hasOtherFilters && proposal.place === PUBLISHED ? true : undefined;
    },
    compare: order && ((a, b) => (order.toLowerCase() === 'asc' ? 1 : -1) * (time(a) - time(b))),
  };
}

function time({ createdAt }: AreaProposal): number {
  return createdAt ? Date.parse(createdAt) : 0;
}
