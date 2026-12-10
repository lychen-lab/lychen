import { ROUTE_NAME } from '@/router/routeNames';

export const ROUTE_SCAN = {
  path: '/scan',
  component: () => import('./View.vue'),
  name: ROUTE_NAME.Scan,
} as const;
