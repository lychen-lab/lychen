import { needsAttention } from '@lychen/typescript-espace/area-match/areaMatchRules';
import { useGetAreaMatches } from '@lychen/vue-espace-api/endpoint/area-match/get-area-matches';
import { computed, type ComputedRef } from 'vue';

/** How many of the latest contacts the navigation looks at. */
const LATEST = 30;

/**
 * How many conversations wait on the user: requests they received and have not answered, and
 * conversations with messages they have not read. Live, for the navigation's badge. It looks at
 * the latest contacts only, where what waits on the user is: an older one moves up as soon as
 * something happens in it.
 */
export function useAreaMatchAttention(): ComputedRef<number> {
  const { data } = useGetAreaMatches({ itemsPerPage: LATEST }, { live: true });

  return computed(() => (data.value?.member ?? []).filter((match) => needsAttention(match)).length);
}
