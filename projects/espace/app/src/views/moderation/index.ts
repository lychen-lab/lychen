import { requireModerator } from '@/composables/useModerator';
import { ROUTE_HOME } from '@/views/home';

/** The two queues of the moderation screen, as its `?tab=` query and its listings' routes say. */
export const MODERATION_TAB = {
  Proposals: 'proposals',
  Requests: 'requests',
} as const;

export type ModerationTab = (typeof MODERATION_TAB)[keyof typeof MODERATION_TAB];

export function toModerationTab(value: unknown): ModerationTab {
  return value === MODERATION_TAB.Requests ? MODERATION_TAB.Requests : MODERATION_TAB.Proposals;
}

export const ROUTE_MODERATION = {
  path: '/moderation',
  component: () => import('./View.vue'),
  name: 'moderation',
  beforeEnter: requireModerator(ROUTE_HOME.name),
} as const;
