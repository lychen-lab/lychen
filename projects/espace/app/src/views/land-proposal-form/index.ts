export const ROUTE_LAND_PROPOSAL_NEW = {
  path: '/my-land-proposals/new',
  component: () => import('./View.vue'),
  name: 'land-proposal-new',
} as const;

export const ROUTE_LAND_PROPOSAL_EDIT = {
  path: '/my-land-proposals/:uuid/edit',
  component: () => import('./View.vue'),
  name: 'land-proposal-edit',
} as const;
