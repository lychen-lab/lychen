import type frFr from './fr-FR';

export default {
  title: 'Moderation',
  subtitle: 'The submitted listings and requests, waiting for your decision.',
  tabs: {
    proposals: 'Listings',
    requests: 'Requests',
    waiting: 'None waiting | 1 waiting | {count} waiting',
  },
  queue: {
    empty_proposals: 'No listing to verify.',
    empty_requests: 'No request to validate.',
    error: 'Unable to load the moderation queue.',
    by: 'By {name}',
    created_at: 'Created on {date}',
  },
  listing: {
    back: 'Back to moderation',
    kind_proposal: 'Listing to verify',
    kind_request: 'Request to validate',
    not_found: 'This item does not exist or was already handled by another moderator.',
    error: 'Unable to load this item.',
    already_handled: 'This item was already handled by another moderator.',
    author: 'Author',
    unknown_author: 'Unknown',
    created_at: 'Created on',
    surface_to_share: 'Surface to share',
    surface_total: 'Total surface',
    altitude: 'Altitude',
    minimal_surface: 'Minimal surface sought',
    description: 'Description',
    activities: 'Activities',
  },
  actions: {
    publish: 'Publish',
    approve: 'Approve',
    reject: 'Reject',
    published: 'Listing published.',
    approved: 'Request approved.',
    rejected: 'Sent back to its author with the reason.',
    already_handled: 'Already handled by another moderator.',
    unavailable:
      'This item is no longer available: already handled by another moderator, or your moderation rights changed.',
    error: 'The action did not go through. Please try again.',
  },
  reject: {
    title: 'Reject',
    description:
      'It becomes a draft again. Its author will read this reason to fix it before submitting it again.',
    reason: 'Reason for rejection',
    reason_placeholder: 'What needs to be fixed…',
    reason_required: 'Give the reason for the rejection.',
    cancel: 'Cancel',
    confirm: 'Reject',
  },
} satisfies typeof frFr;
