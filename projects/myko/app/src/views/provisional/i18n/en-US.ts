import type { RouteName } from '@/router/routeNames';

import type frFr from './fr-FR';

const titles: Partial<Record<RouteName, string>> = {
  log_detail: 'Log details',
  labels: 'Labels',
  scan: 'Scan',
  stats: 'Statistics',
};

export default {
  titles,
  coming_soon: 'This screen is coming soon.',
} satisfies typeof frFr;
