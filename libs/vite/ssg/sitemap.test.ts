import { describe, expect, it } from 'vitest';

import { isIndexable, robotsTxt, sitemapPages, sitemapXml } from './sitemap.ts';

const BUILT = [
  '/',
  '/fr-FR',
  '/en-US',
  '/fr-FR/privacy-policy',
  '/en-US/privacy-policy',
  '/fr-FR/how-it-works',
];

describe('sitemapPages', () => {
  it('leaves out the root, which only redirects to a locale', () => {
    expect(sitemapPages(BUILT).map((page) => page.path)).not.toContain('/');
  });

  it('links a page to itself in every locale it is built in, then to the default', () => {
    const page = sitemapPages(BUILT).find((p) => p.path === '/en-US/privacy-policy');

    expect(page?.alternates).toEqual([
      { hreflang: 'fr-FR', path: '/fr-FR/privacy-policy' },
      { hreflang: 'en-US', path: '/en-US/privacy-policy' },
      { hreflang: 'x-default', path: '/fr-FR/privacy-policy' },
    ]);
  });

  it('only links the locales a page is built in', () => {
    const page = sitemapPages(BUILT).find((p) => p.path === '/fr-FR/how-it-works');

    expect(page?.alternates).toEqual([
      { hreflang: 'fr-FR', path: '/fr-FR/how-it-works' },
      { hreflang: 'x-default', path: '/fr-FR/how-it-works' },
    ]);
  });

  it('ranks the home pages first and the legal pages last', () => {
    const byPath = new Map(sitemapPages(BUILT).map((page) => [page.path, page]));

    expect(byPath.get('/fr-FR')).toMatchObject({ priority: 1, changefreq: 'weekly' });
    expect(byPath.get('/fr-FR/how-it-works')).toMatchObject({
      priority: 0.7,
      changefreq: 'monthly',
    });
    expect(byPath.get('/fr-FR/privacy-policy')).toMatchObject({
      priority: 0.3,
      changefreq: 'yearly',
    });
  });

  it('gives a page outside the locales no alternate', () => {
    expect(sitemapPages(['/404'])[0]?.alternates).toEqual([]);
  });
});

describe('sitemapXml', () => {
  it('writes each page with its alternates, the host placeholder kept as it is', () => {
    const xml = sitemapXml(
      'https://${HOST}',
      sitemapPages(['/fr-FR', '/en-US']),
      new Date('2026-12-20T00:00:00Z'),
    );

    expect(xml).toContain('xmlns:xhtml="http://www.w3.org/1999/xhtml"');
    expect(xml).toContain('<loc>https://${HOST}/en-US</loc>');
    expect(xml).toContain('<lastmod>2026-12-20T00:00:00.000Z</lastmod>');
    expect(xml).toContain('<priority>1.0</priority>');
    expect(xml).toContain(
      '<xhtml:link rel="alternate" hreflang="x-default" href="https://${HOST}/fr-FR" />',
    );
  });
});

describe('robotsTxt', () => {
  it('keeps the project’s rules and points to the sitemap once', () => {
    expect(
      robotsTxt('https://${HOST}', 'User-agent: *\nDisallow: /draft\nSitemap: https://old/s.xml\n'),
    ).toBe('User-agent: *\nDisallow: /draft\n\nSitemap: https://${HOST}/sitemap.xml\n');
  });

  it('allows everything when the project has no rules of its own', () => {
    expect(robotsTxt('https://example.org')).toBe(
      'User-agent: *\nAllow: /\n\nSitemap: https://example.org/sitemap.xml\n',
    );
  });
});

describe('isIndexable', () => {
  it('leaves out a page whose robots meta says noindex', () => {
    expect(isIndexable('<head><meta name="robots" content="noindex, nofollow"></head>')).toBe(
      false,
    );
    expect(isIndexable('<head><meta content="noindex" name="robots"></head>')).toBe(true);
    expect(isIndexable('<head><meta name="robots" content="index"></head>')).toBe(true);
    expect(isIndexable('<head><title>noindex</title></head>')).toBe(true);
  });
});
