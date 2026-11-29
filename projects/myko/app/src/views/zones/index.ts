import { ROUTE_NAME } from '@/router/routeNames';

export const ROUTE_ZONES = {
  path: '/zones',
  component: () => import('./View.vue'),
  name: ROUTE_NAME.Zones,
} as const;
