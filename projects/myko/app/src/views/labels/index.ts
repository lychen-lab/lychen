import { ROUTE_NAME } from '@/router/routeNames';

export const ROUTE_LABELS = {
  path: '/labels',
  component: () => import('./View.vue'),
  name: ROUTE_NAME.Labels,
} as const;
