import { computed, reactive } from 'vue';
import type { InfiniteData, UseInfiniteQueryReturnType } from '@tanstack/vue-query';
import { AREA_PROPOSAL_STATE } from '@lychen/vue-business-espace-core/area-proposal/immutable/areaProposalState';
import { AREA_REQUEST_STATE } from '@lychen/vue-business-espace-core/area-request/immutable/areaRequestState';
import { useGetInfiniteAreaProposals } from '@lychen/vue-business-espace-api/endpoints/area-proposal/get-area-proposals';
import { useGetInfiniteAreaRequests } from '@lychen/vue-business-espace-api/endpoints/area-request/get-area-requests';
import { fullName } from '@/helpers/cards';

/** A listing waiting in a queue, as the queue shows it. */
export interface QueueItem {
  uuid: string;
  title?: string | null;
  city?: string | null;
  author: string;
  createdAt?: string | null;
}

/** A queue's listings, how many wait in all, and the state of its pages. */
export interface ModerationQueue {
  items: QueueItem[];
  /** Undefined until the first page is in. */
  total: number | undefined;
  isPending: boolean;
  isLoadingError: boolean;
  isFetching: boolean;
  isFetchingNextPage: boolean;
  isFetchNextPageError: boolean;
  hasNextPage: boolean;
  fetchNextPage: () => unknown;
  refetch: () => unknown;
}

// The oldest first: a queue is handled in the order the listings were submitted. Without the
// moderator's own listings, which they may not decide on (the API answers 404).
const QUEUE = { 'order[createdAt]': 'asc', mine: false } as const;

// Requests are not published on Mercure yet: their queue checks for changes every minute
// instead, on top of the refetch whenever the window gets the focus again.
const REQUESTS_REFETCH_INTERVAL = 60_000;

/** A page of a list, as the endpoint composables give it. */
interface Page<Member> {
  member: Member[];
  totalItems?: number;
}

function toQueue<Member>(
  query: UseInfiniteQueryReturnType<InfiniteData<Page<Member>, number>, Error>,
  toItem: (member: Member) => QueueItem,
): ModerationQueue {
  return reactive({
    items: computed(() => query.data.value?.pages.flatMap((page) => page.member.map(toItem)) ?? []),
    total: computed(() => query.data.value?.pages[0]?.totalItems),
    isPending: query.isPending,
    isLoadingError: query.isLoadingError,
    isFetching: query.isFetching,
    isFetchingNextPage: query.isFetchingNextPage,
    isFetchNextPageError: query.isFetchNextPageError,
    hasNextPage: query.hasNextPage,
    fetchNextPage: () => query.fetchNextPage(),
    refetch: () => query.refetch(),
  });
}

/**
 * The two moderation queues: the proposals waiting for verification, kept live, and the
 * requests pending validation, others' only. The API only gives them to moderators; anyone else would get
 * their own listings in these places.
 */
export function useModerationQueues() {
  const proposals = toQueue(
    // Live: a proposal submitted, or handled by another moderator, joins or leaves the queue.
    useGetInfiniteAreaProposals({ ...QUEUE, place: AREA_PROPOSAL_STATE.Verification }),
    (proposal) => ({
      uuid: proposal.uuid,
      title: proposal.title,
      city: proposal.city,
      author: fullName(proposal.proposerFirstName, proposal.proposerLastName),
      createdAt: proposal.createdAt,
    }),
  );

  const requests = toQueue(
    useGetInfiniteAreaRequests(
      { ...QUEUE, place: AREA_REQUEST_STATE.PendingValidation },
      { refetchInterval: REQUESTS_REFETCH_INTERVAL },
    ),
    (request) => ({
      uuid: request.uuid,
      title: request.title,
      city: request.city,
      author: fullName(request.requesterFirstName, request.requesterLastName),
      createdAt: request.createdAt,
    }),
  );

  return { proposals, requests };
}
