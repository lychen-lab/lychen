import { afterEach, describe, expect, it, vi } from 'vitest';

import viteConfig from './vite.config';

describe('vite.config', () => {
  afterEach(() => {
    vi.unstubAllEnvs();
  });

  it('refuses to build with the fake login on, whatever the mode', () => {
    vi.stubEnv('VITE_MYKO_FAKE_AUTH', 'true');

    for (const mode of ['production', 'development']) {
      expect(() => viteConfig({ command: 'build', mode })).toThrow(/VITE_MYKO_FAKE_AUTH/);
    }
  });

  it('builds with the fake login off', () => {
    vi.stubEnv('VITE_MYKO_FAKE_AUTH', 'false');

    expect(viteConfig({ command: 'build', mode: 'production' }).build).toEqual({ sourcemap: true });
  });

  it('serves with the fake login on, for local runs', () => {
    vi.stubEnv('VITE_MYKO_FAKE_AUTH', 'true');

    expect(() => viteConfig({ command: 'serve', mode: 'development' })).not.toThrow();
  });
});
