// @vitest-environment jsdom
import { afterEach, describe, expect, it } from 'vitest';
import { mountComponent } from '../../testing/dom';
import AreaMatchCard from './AreaMatchCard.vue';

let mounted: ReturnType<typeof mountComponent> | undefined;

afterEach(() => mounted?.unmount());

const MATCH = {
  id: 'm1',
  state: 'requested',
  proposal: { id: 'p1', title: 'Potager de la Croix-Rousse' },
  introduction: 'Bonjour, je cherche un potager.',
  requester: { firstName: 'Alex' },
  owner: { firstName: 'Camille' },
  respondBy: new Date(Date.now() + 86_400_000),
  createdAt: new Date('2026-12-20T10:00:00Z'),
} as const;

function render(match: Record<string, unknown>) {
  mounted = mountComponent(AreaMatchCard, { match: { ...MATCH, ...match } });
  return mounted.element;
}

describe('AreaMatchCard', () => {
  it('shows the owner who asks them, the introduction, and that they have to answer', () => {
    const element = render({ myRole: 'owner' });

    expect(element.querySelector('[data-other-party]')?.textContent?.trim()).toBe(
      'Demande de Alex',
    );
    expect(element.querySelector('[data-preview]')?.textContent?.trim()).toBe(
      'Bonjour, je cherche un potager.',
    );
    expect(element.querySelector('[data-to-answer]')).not.toBeNull();
    expect(element.querySelector('[data-state]')?.textContent?.trim()).toBe('En attente');
  });

  it('shows the requester the owner, the latest message and what they have not read', () => {
    const element = render({
      myRole: 'requester',
      state: 'accepted',
      lastMessage: 'Venez samedi !',
      lastMessageAt: new Date('2026-12-21T09:00:00Z'),
      unreadMessages: 2,
    });

    expect(element.querySelector('[data-other-party]')?.textContent?.trim()).toBe('Avec Camille');
    expect(element.querySelector('[data-preview]')?.textContent?.trim()).toBe('Venez samedi !');
    expect(element.querySelector('[data-to-answer]')).toBeNull();
    const unread = element.querySelector('[data-unread]');
    expect(unread?.textContent?.trim()).toBe('2');
    expect(unread?.getAttribute('aria-label')).toBe('2 messages non lus');
    expect(element.querySelector('time')?.getAttribute('datetime')).toBe(
      '2026-12-21T09:00:00.000Z',
    );
  });
});
