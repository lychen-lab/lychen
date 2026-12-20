import { describe, expect, it } from 'vitest';
import { appLinks } from './appLinks';

describe('appLinks', () => {
  it('leads to the Tally forms, in a new tab, until the app has an address', () => {
    for (const appUrl of [undefined, '', '${ESPACE_APP_URL}']) {
      const links = appLinks(appUrl);

      expect(links.proposeSpace).toEqual({ href: 'https://tally.so/r/b5ryEZ', target: '_blank' });
      expect(links.findSpace).toEqual({ href: 'https://tally.so/r/D4DPME', target: '_blank' });
      expect(links.contact('abc')).toEqual(links.findSpace);
    }
  });

  it('leads to the app’s pages once it has one, a proposal’s own included', () => {
    const links = appLinks('https://app.espace.lychen.org/');

    expect(links.proposeSpace).toEqual({
      href: 'https://app.espace.lychen.org/my-land-proposals/new',
    });
    expect(links.findSpace).toEqual({ href: 'https://app.espace.lychen.org/land-proposals' });
    expect(links.contact('0195d0b4')).toEqual({
      href: 'https://app.espace.lychen.org/land-proposal/0195d0b4',
    });
  });
});
