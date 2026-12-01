import { ROUTE_NAME } from '@/router/routeNames';

export const ROUTE_LOG_NEW_BATCH = {
  path: '/logs/new-batch',
  component: () => import('./View.vue'),
  name: ROUTE_NAME.LogNewBatch,
} as const;
