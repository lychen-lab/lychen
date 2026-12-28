import { focusManager, useQueryClient } from '@tanstack/vue-query';
import { applyUpdate, updatedCollection, type LiveResource } from './applyUpdate';
import { useMercure, type MercureSubscription } from './useMercure';

/**
 * Keeps every read of these resources, Get and GetCollection, in step with the changes anyone
 * makes, pushed over Mercure. Called once per app, where its user is signed in: the endpoint
 * composables have nothing to do for it. An API's lib wraps it with its resources, by the path of
 * their collection, and the request for its subscription, as `useEspaceLiveUpdates` does.
 *
 * An item changes on screen without waiting for a request (`applyUpdate`). What only the API can
 * tell (an item that joins or leaves a list, the order, the counts) is asked at once: the lists on
 * screen are refetched. The updates received meanwhile share one more refetch, right after it, so
 * a burst never piles requests up.
 */
export function useLiveResources(
  subscribe: () => Promise<MercureSubscription | undefined>,
  resources: Record<string, LiveResource>,
): void {
  const queryClient = useQueryClient();
  const refetching = new Set<LiveResource>();
  /** Changed again since their refetch was sent: its answer may date from before. */
  const outdated = new Set<LiveResource>();

  async function refetchLists(resource: LiveResource) {
    outdated.add(resource);
    if (refetching.has(resource)) {
      return;
    }
    refetching.add(resource);
    const queryKey = resource.keys.lists();
    // Hidden, the app shows its lists to no one: they are stale, so Tanstack Query refetches them
    // when it is looked at again.
    while (outdated.has(resource) && focusManager.isFocused()) {
      outdated.delete(resource);
      // A refetch sends again a request on its way, but a list's first one, which it waits for.
      await queryClient.cancelQueries({
        queryKey,
        type: 'active',
        predicate: ({ state }) => state.data === undefined,
      });
      await queryClient.refetchQueries({ queryKey, type: 'active' });
    }
    outdated.delete(resource);
    refetching.delete(resource);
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
      void refetchLists(resource);
    },
  );
}
