import { ROUTE_NAME } from '@/router/routeNames';

export const ROUTE_LOG_DETAIL = {
  path: '/logs/:uuid',
  component: () => import('./View.vue'),
  name: ROUTE_NAME.LogDetail,
} as const;
