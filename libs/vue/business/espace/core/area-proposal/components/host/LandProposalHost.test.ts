// @vitest-environment jsdom
import { afterEach, describe, expect, it } from 'vitest';
import { mountComponent } from '../../../testing/dom';
import LandProposalHost from './LandProposalHost.vue';

let mounted: ReturnType<typeof mountComponent> | undefined;

afterEach(() => mounted?.unmount());

function hostName(proposal: Record<string, unknown>): string | undefined {
  mounted?.unmount();
  mounted = mountComponent(LandProposalHost, { proposal });
  return mounted.element.querySelector('[data-host-name]')?.textContent?.trim();
}

describe('LandProposalHost', () => {
  it('names the host by their first name and the initial of their last one', () => {
    expect(hostName({ proposerFirstName: 'Camille', proposerLastName: 'tardieu' })).toBe(
      'Proposé par Camille T.',
    );
    expect(hostName({ proposerFirstName: 'Camille' })).toBe('Proposé par Camille');
  });

  it('says a member offers it when the API gives no name', () => {
    expect(hostName({})).toBe('Proposé par un membre');
  });

  it('gives the day of the listing', () => {
    hostName({ proposerFirstName: 'Camille', createdAt: '2026-03-12T12:00:00+00:00' });
    expect(mounted?.element.textContent).toContain('Annonce du 12 mars 2026');
  });
});
