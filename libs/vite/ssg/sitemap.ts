import { existsSync, globSync, readFileSync, writeFileSync } from 'node:fs';
import path from 'node:path';

/** The locales every website is built in, the first one the default (`x-default`). */
export const LOCALES = ['fr-FR', 'en-US'] as const;

// Legal pages, by their last path segment: they rarely change and should not
// compete with the content pages.
const LEGAL_PAGES = ['privacy-policy', 'terms-of-use'];

export interface SitemapPage {
  /** The page's path, e.g. `/fr-FR/privacy-policy`. */
  path: string;
  priority: number;
  changefreq: 'weekly' | 'monthly' | 'yearly';
  /** The page in every locale it is built in, itself included, then `x-default`. */
  alternates: { hreflang: string; path: string }[];
}

/**
 * The sitemap's pages, from the paths of the built pages. The root only redirects to a locale
 * (libs/caddy/ssg/Caddyfile) and is left out. A crawler only reads two hints: the locale home
 * pages rank first, the legal pages last.
 */
export function sitemapPages(paths: string[]): SitemapPage[] {
  const built = new Set(paths);

  return [...built]
    .filter((page) => page !== '/')
    .sort()
    .map((page) => {
      const segments = page.split('/').filter(Boolean);
      const [first, ...rest] = segments;
      const isLocalized = (LOCALES as readonly string[]).includes(first ?? '');
      const suffix = rest.length ? `/${rest.join('/')}` : '';
      function inLocale(locale: string): string {
        return `/${locale}${suffix}`;
      }
      const locales = isLocalized ? LOCALES.filter((locale) => built.has(inLocale(locale))) : [];
      const defaultPath = inLocale(LOCALES[0]);

      return {
        path: page,
        ...hints(segments),
        alternates: [
          ...locales.map((locale) => ({ hreflang: locale, path: inLocale(locale) })),
          ...(locales.length && built.has(defaultPath)
            ? [{ hreflang: 'x-default', path: defaultPath }]
            : []),
        ],
      };
    });
}

function hints(segments: string[]): Pick<SitemapPage, 'priority' | 'changefreq'> {
  if (segments.length === 1) {
    return { priority: 1, changefreq: 'weekly' };
  }
  if (LEGAL_PAGES.includes(segments.at(-1) ?? '')) {
    return { priority: 0.3, changefreq: 'yearly' };
  }
  return { priority: 0.7, changefreq: 'monthly' };
}

function escapeXml(value: string): string {
  return value
    .replaceAll('&', '&amp;')
    .replaceAll('<', '&lt;')
    .replaceAll('>', '&gt;')
    .replaceAll('"', '&quot;');
}

/** The sitemap, each page linked to its other locales (`xhtml:link`, as Google reads them). */
export function sitemapXml(origin: string, pages: SitemapPage[], lastmod: Date): string {
  const urls = pages.map((page) =>
    [
      '  <url>',
      `    <loc>${escapeXml(origin + page.path)}</loc>`,
      `    <lastmod>${lastmod.toISOString()}</lastmod>`,
      `    <changefreq>${page.changefreq}</changefreq>`,
      `    <priority>${page.priority.toFixed(1)}</priority>`,
      ...page.alternates.map(
        (alternate) =>
          `    <xhtml:link rel="alternate" hreflang="${alternate.hreflang}" href="${escapeXml(origin + alternate.path)}" />`,
      ),
      '  </url>',
    ].join('\n'),
  );

  return [
    '<?xml version="1.0" encoding="UTF-8"?>',
    '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">',
    ...urls,
    '</urlset>',
    '',
  ].join('\n');
}

/** robots.txt: the project's own rules (its public/robots.txt), then where the sitemap is. */
export function robotsTxt(origin: string, rules?: string): string {
  const own = (rules ?? 'User-agent: *\nAllow: /')
    .split('\n')
    .filter((line) => !/^sitemap:/i.test(line.trim()))
    .join('\n')
    .trim();

  return `${own}\n\nSitemap: ${origin}/sitemap.xml\n`;
}

/** Whether a built page lets crawlers index it: not when its robots meta says `noindex`. */
export function isIndexable(html: string): boolean {
  return !/<meta\b[^>]*\bname=["']robots["'][^>]*\bcontent=["'][^"']*\bnoindex\b/i.test(html);
}

/**
 * Writes `sitemap.xml` and `robots.txt` into the build. `origin` may hold the `${HOST}`
 * placeholder, which the image's entrypoint fills in (libs/docker/frontend/entrypoint.sh).
 */
export function writeSeoFiles(outDir: string, origin: string, lastmod = new Date()): void {
  const paths = globSync('**/index.html', { cwd: outDir })
    .filter((file) => isIndexable(readFileSync(path.join(outDir, file), 'utf8')))
    .map((file) => `/${file.split(/[\\/]/).slice(0, -1).join('/')}`);
  writeFileSync(path.join(outDir, 'sitemap.xml'), sitemapXml(origin, sitemapPages(paths), lastmod));

  const robots = path.join(outDir, 'robots.txt');
  writeFileSync(
    robots,
    robotsTxt(origin, existsSync(robots) ? readFileSync(robots, 'utf8') : undefined),
  );
}
