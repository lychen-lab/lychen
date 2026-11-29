import { ROUTE_NAME } from '@/router/routeNames';

export const ROUTE_STRAIN_NEW = {
  path: '/strains/new',
  component: () => import('./View.vue'),
  name: ROUTE_NAME.StrainNew,
} as const;

export const ROUTE_STRAIN_EDIT = {
  path: '/strains/:uuid/edit',
  component: () => import('./View.vue'),
  name: ROUTE_NAME.StrainEdit,
} as const;
