import type frFr from './fr-FR';

export default {
  title: 'Statistics',
  group_by: 'Group by',
  period: 'Period',
  from: 'From',
  to: 'To',
  total: 'Total: {weight}',
  harvest_count: 'No harvest | {count} harvest | {count} harvests',
  unknown: 'Not set',
  empty: 'No harvest in this period.',
  load_error: 'Could not load the statistics.',
} satisfies typeof frFr;
