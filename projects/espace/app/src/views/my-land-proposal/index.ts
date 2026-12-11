export const ROUTE_MY_LAND_PROPOSAL = {
  path: '/my-land-proposals/:uuid',
  component: () => import('./View.vue'),
  name: 'my-land-proposal',
} as const;
