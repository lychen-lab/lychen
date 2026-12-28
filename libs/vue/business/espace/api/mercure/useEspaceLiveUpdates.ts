import type { LiveResource } from '@lychen/vue-api-query/mercure/applyUpdate';
import { useLiveResources } from '@lychen/vue-api-query/mercure/useLiveResources';
import { useEspaceApi } from '../client/useEspaceApi';
import { areaMatchKeys } from '../endpoints/area-match/queryKeys';
import { areaProposalKeys } from '../endpoints/area-proposal/queryKeys';

/**
 * The resources espace-api publishes: to every signed-in user (`MercureSubscriptionProvider::TOPICS`),
 * and to the two parties of a contact alone (`AreaMatchTopics`).
 */
const LIVE_RESOURCES: Record<string, LiveResource> = {
  '/api/area_proposals': { keys: areaProposalKeys, readerFields: ['mine'] },
  // Without the reader's side (`myRole`, `unreadMessages`): the contact is read again.
  '/api/area_matches': { keys: areaMatchKeys, refetchedUuid: ({ uuid }) => String(uuid) },
  // A conversation is read under its contact's key, whose unread messages change with it.
  '/api/area_match_messages': {
    keys: areaMatchKeys,
    refetchedUuid: ({ matchId }) => String(matchId),
  },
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
