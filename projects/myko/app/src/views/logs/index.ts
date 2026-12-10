import { ROUTE_NAME } from '@/router/routeNames';

export const ROUTE_LOGS = {
  path: '/logs',
  component: () => import('./View.vue'),
  name: ROUTE_NAME.Logs,
} as const;
