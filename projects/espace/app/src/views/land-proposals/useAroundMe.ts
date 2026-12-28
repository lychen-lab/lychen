import { onScopeDispose, readonly, ref } from 'vue';
import type { SearchPoint } from '@lychen/vue-business-espace-core/area-proposal/components/filters/landProposalFilters';
import { formatPoint } from './proposalFilters';

export type LocationFailure = 'location_denied' | 'location_unavailable';

const LOCATION_OPTIONS = { maximumAge: 10 * 60 * 1000, timeout: 10_000 };

/**
 * The last point the browser gave, as the URL writes it. It outlives the screen, which the person
 * leaves for a proposal and comes back to, but not the visit: a point in the URL may as well be
 * somebody else's, who shared the link.
 */
const lastLocated = ref<string>();

/**
 * "Around me": where the browser says the person is. They may refuse, and may take their time:
 * the browser cannot be told to stop, so an answer that comes after `cancel`, or once the screen
 * is gone, is ignored.
 */
export function useAroundMe(onLocated: (point: SearchPoint) => void) {
  const locating = ref(false);
  const failure = ref<LocationFailure>();
  let attempt = 0;

  function cancel() {
    attempt += 1;
    locating.value = false;
    failure.value = undefined;
  }

  function locate() {
    cancel();
    if (!('geolocation' in navigator)) {
      failure.value = 'location_unavailable';
      return;
    }

    locating.value = true;
    const current = attempt;
    navigator.geolocation.getCurrentPosition(
      ({ coords: { latitude, longitude } }) => {
        if (current === attempt) {
          locating.value = false;
          lastLocated.value = formatPoint({ latitude, longitude });
          onLocated({ latitude, longitude });
        }
      },
      ({ code, PERMISSION_DENIED }) => {
        if (current === attempt) {
          locating.value = false;
          failure.value = code === PERMISSION_DENIED ? 'location_denied' : 'location_unavailable';
        }
      },
      LOCATION_OPTIONS,
    );
  }

  /** Whether this point is where the browser located the person, during this visit. */
  function isAroundMe(point: SearchPoint): boolean {
    return formatPoint(point) === lastLocated.value;
  }

  onScopeDispose(cancel);

  return { locating: readonly(locating), failure: readonly(failure), locate, cancel, isAroundMe };
}
