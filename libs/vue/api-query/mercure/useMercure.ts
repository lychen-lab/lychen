import { EventSource } from 'eventsource';
import { onScopeDispose, toValue, watch, type MaybeRefOrGetter } from 'vue';

/**
 * What a signed-in user needs to receive an API's updates: where the hub is, and a
 * short-lived subscriber token stating which topics they may hear. espace-api serves it
 * at `GET /api/mercure_subscription`.
 */
export interface MercureSubscription {
  hubUrl?: string;
  token?: string;
}

/**
 * An update an API pushed to the hub. A created or updated resource comes whole, exactly
 * as `GET` on its IRI returns it; a deleted one only as its `@id`.
 */
export type MercureUpdate = { '@id': string } & Record<string, unknown>;

/** Whether the update reports a deletion, which carries nothing but the resource's `@id`. */
export function isDeletion(update: MercureUpdate): boolean {
  return Object.keys(update).length === 1;
}

/**
 * The uuid of the resource an update is about: the end of its `@id`, the one thing a
 * deletion carries too.
 */
export function updatedUuid(update: MercureUpdate): string {
  return update['@id'].split('/').pop() ?? '';
}

/**
 * Selects the topics to listen to, as the Mercure 1.0 protocol does: a resource IRI
 * (`/api/area_proposals/0198…`), or, with `matchType: 'urlpattern'`, a URL pattern
 * matching a family of them (`/api/area_proposals/:uuid`).
 */
export type MercureMatcher = { match: string; matchType?: 'exact' | 'urlpattern' };

const RECONNECT_DELAY_MS = 5000;

/**
 * Listens to the updates an API publishes on the central Mercure hub, for as long as the
 * calling component — or effect scope — lives. An API's lib wraps it with the request
 * that gets its subscription, as `useEspaceMercure` does.
 *
 * Updates are private, so the hub only delivers those the API's token lets this user
 * receive, whatever the matchers select.
 */
export function useMercure(
  subscribe: () => Promise<MercureSubscription | undefined>,
  matchers: MaybeRefOrGetter<MercureMatcher[]>,
  onUpdate: (update: MercureUpdate) => void,
): void {
  let source: EventSource | undefined;
  let reconnectTimer: ReturnType<typeof setTimeout> | undefined;
  let lastEventId: string | undefined;
  // Bumped by every connection attempt and by disposal, so a token that arrives after
  // the matchers changed or the component unmounted is dropped instead of used.
  let generation = 0;

  function disconnect() {
    clearTimeout(reconnectTimer);
    source?.close();
    source = undefined;
  }

  async function connect() {
    const current = ++generation;
    disconnect();

    const selected = toValue(matchers);
    if (selected.length === 0) {
      return;
    }

    // Subscriber tokens are short-lived: fetch a fresh one for every connection.
    const subscription = await subscribe().catch(() => undefined);
    if (current !== generation) {
      return;
    }
    if (!subscription?.hubUrl || !subscription.token) {
      reconnectTimer = setTimeout(connect, RECONNECT_DELAY_MS);
      return;
    }

    const url = new URL(subscription.hubUrl);
    for (const { match, matchType } of selected) {
      url.searchParams.append(matchType === 'urlpattern' ? 'match_urlpattern' : 'match', match);
    }
    if (lastEventId) {
      // Replays whatever was published while this client was reconnecting.
      url.searchParams.set('last_event_id', lastEventId);
    }

    // The hub takes the token from the Authorization header only — never from the URL,
    // where it would leak (RFC 9700) — and a native EventSource cannot set headers. This
    // one streams over fetch, which can; the alternative, a cookie, cannot reach a hub on
    // another domain than the API's.
    const { token } = subscription;
    const eventSource = new EventSource(url, {
      fetch: (input, init) =>
        fetch(input, { ...init, headers: { ...init.headers, Authorization: `Bearer ${token}` } }),
    });
    eventSource.onmessage = (event: MessageEvent<string>) => {
      lastEventId = event.lastEventId;
      onUpdate(JSON.parse(event.data) as MercureUpdate);
    };
    eventSource.onerror = () => {
      // Dropped connections are retried on their own, resuming from the last event. A
      // *closed* source means the hub turned the request down — an expired token,
      // typically — so start over with a new one.
      if (eventSource.readyState === EventSource.CLOSED) {
        reconnectTimer = setTimeout(connect, RECONNECT_DELAY_MS);
      }
    };
    source = eventSource;
  }

  watch(() => toValue(matchers), connect, { immediate: true, deep: true });

  onScopeDispose(() => {
    generation++;
    disconnect();
  });
}
