import type frFr from './fr-FR';

export default {
  title: 'My requests',
  request: 'Look for a space',
  tabs_label: 'State of my requests',
  loading: 'Loading your requests…',
  load_error: 'Your requests could not be loaded.',
  load_more: 'Show more',
  retry: 'Retry',
  empty: {
    draft: 'No draft. Describe the space you are looking for to start.',
    pending_validation: 'No request waiting for validation.',
    active: 'No active request.',
    archived: 'No archived request.',
  },
  tab: {
    draft: 'Drafts',
    pending_validation: 'Pending validation',
    active: 'Active',
    archived: 'Archived',
  },
} satisfies typeof frFr;
