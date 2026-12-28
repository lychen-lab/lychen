import type { LiveResource } from '@lychen/vue-api-query/mercure/applyUpdate';
import { useLiveResources } from '@lychen/vue-api-query/mercure/useLiveResources';
import { useEspaceApi } from '../client/useEspaceApi';
import { areaProposalKeys } from '../endpoints/area-proposal/queryKeys';

/** The resources espace-api publishes (`MercureSubscriptionProvider::TOPICS`). */
const LIVE_RESOURCES: Record<string, LiveResource> = {
  '/api/area_proposals': { keys: areaProposalKeys },
};

/**
 * Keeps what the app shows of espace-api in step with the changes anyone makes, for as long as
 * the calling component lives: call it once, where the user is signed in.
 */
export function useEspaceLiveUpdates(): void {
  const { api } = useEspaceApi();
  useLiveResources(
    // A fresh subscriber token for every connection.
    async () => (await api.apiMercureSubscriptionGet({ throwOnError: true })).data,
    LIVE_RESOURCES,
  );
}
