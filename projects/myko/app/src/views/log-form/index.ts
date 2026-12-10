import { ROUTE_NAME } from '@/router/routeNames';

export const ROUTE_LOG_NEW = {
  path: '/logs/new',
  component: () => import('./View.vue'),
  name: ROUTE_NAME.LogNew,
} as const;

export const ROUTE_LOG_EDIT = {
  path: '/logs/:uuid/edit',
  component: () => import('./View.vue'),
  name: ROUTE_NAME.LogEdit,
} as const;
