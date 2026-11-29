import { ROUTE_NAME } from '@/router/routeNames';

export const ROUTE_STRAINS = {
  path: '/strains',
  component: () => import('./View.vue'),
  name: ROUTE_NAME.Strains,
} as const;
