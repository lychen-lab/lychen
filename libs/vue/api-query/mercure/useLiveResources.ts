import { focusManager, useQueryClient } from '@tanstack/vue-query';
import { onScopeDispose } from 'vue';
import { applyUpdate, updatedCollection, type LiveResource } from './applyUpdate';
import { useMercure, type MercureSubscription } from './useMercure';

/**
 * The lists on screen are refetched this long after an update, once for all those received
 * meanwhile. The delay is drawn between the two, so that the fronts that received the same update
 * do not all ask the API at once.
 */
export const CATCH_UP_DELAY_MS = { min: 5_000, max: 30_000 };

/**
 * Keeps every read of these resources, Get and GetCollection, in step with the changes anyone
 * makes, pushed over Mercure. Called once per app, where its user is signed in: the endpoint
 * composables have nothing to do for it. An API's lib wraps it with its resources, by the path of
 * their collection, and the request for its subscription, as `useEspaceLiveUpdates` does.
 *
 * An item changes on screen at once, without a request (`applyUpdate`). What only the API can tell
 * (an item that joins or leaves a list, the order, the counts) comes from it a little later: one
 * refetch of the lists on screen, however many updates.
 */
export function useLiveResources(
  subscribe: () => Promise<MercureSubscription | undefined>,
  resources: Record<string, LiveResource>,
): void {
  const queryClient = useQueryClient();
  const outdated = new Set<LiveResource>();
  let catchUpTimer: ReturnType<typeof setTimeout> | undefined;

  function catchUp() {
    catchUpTimer = undefined;
    // Hidden, the app shows its lists to no one: they are stale, so Tanstack Query refetches them
    // when it is looked at again.
    if (focusManager.isFocused()) {
      for (const { keys } of outdated) {
        void queryClient.refetchQueries({ queryKey: keys.lists(), type: 'active' });
      }
    }
    outdated.clear();
  }

  useMercure(
    subscribe,
    Object.keys(resources).map((path) => ({ match: `${path}/:uuid`, matchType: 'urlpattern' })),
    (update) => {
      const resource = resources[updatedCollection(update)];
      if (!resource) {
        return;
      }
      applyUpdate(queryClient, resource, update);
      outdated.add(resource);
      const { min, max } = CATCH_UP_DELAY_MS;
      catchUpTimer ??= setTimeout(catchUp, min + Math.random() * (max - min));
    },
  );

  onScopeDispose(() => clearTimeout(catchUpTimer));
}
