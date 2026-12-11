import { computed, reactive } from 'vue';
import type { InfiniteData, UseInfiniteQueryReturnType } from '@tanstack/vue-query';
import { AREA_PROPOSAL_STATE } from '@lychen/typescript-front-model-business/area/AreaProposal';
import { AREA_REQUEST_STATE } from '@lychen/typescript-front-model-business/area/AreaRequest';
import { useGetInfiniteAreaProposals } from '@lychen/vue-espace-api/endpoint/area-proposal/get-area-proposals';
import { useGetInfiniteAreaRequests } from '@lychen/vue-espace-api/endpoint/area-request/get-area-requests';
import { fullName } from '@/helpers/cards';

/** A listing waiting in a queue, as the queue shows it. */
export interface QueueItem {
  id: string;
  title: string;
  city?: string;
  author: string;
  createdAt?: Date;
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
    useGetInfiniteAreaProposals(
      { ...QUEUE, place: AREA_PROPOSAL_STATE.Verification },
      // Live: a proposal submitted, or handled by another moderator, joins or leaves the queue.
      { live: true },
    ),
    (proposal) => ({
      id: proposal.id,
      title: proposal.title,
      city: proposal.city,
      author: fullName(proposal.proposer),
      createdAt: proposal.createdAt,
    }),
  );

  const requests = toQueue(
    useGetInfiniteAreaRequests(
      { ...QUEUE, place: AREA_REQUEST_STATE.PendingValidation },
      { refetchInterval: REQUESTS_REFETCH_INTERVAL },
    ),
    (request) => ({
      id: request.id,
      title: request.title,
      city: request.city,
      author: fullName(request.requester),
      createdAt: request.createdAt,
    }),
  );

  return { proposals, requests };
}
