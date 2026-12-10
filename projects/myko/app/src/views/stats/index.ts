import { ROUTE_NAME } from '@/router/routeNames';

export const ROUTE_STATS = {
  path: '/stats',
  component: () => import('./View.vue'),
  name: ROUTE_NAME.Stats,
} as const;
