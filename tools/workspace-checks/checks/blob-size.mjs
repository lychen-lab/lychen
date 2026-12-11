// A committed file stays in every clone for good, even once deleted: a 72.7 MB
// City.png, replaced by a .webp the day it was added (2025-02-25), still weighs
// on each one. A file over the limit must be listed in ALLOWED, with its reason.

import { execFileSync } from 'node:child_process';
import { matchesGlob } from 'node:path';

const LIMIT = 1024 * 1024;
const SELF = 'tools/workspace-checks/checks/blob-size.mjs';

// Exact paths, or narrow globs (`*` stays within one path segment). An entry
// that matches no tracked file is an error too, so that no exemption outlives
// the files it was written for.
const ALLOWED = [
  // The Symfony security checker's binary (6 MB), one per API and one in the
  // API template, until they are deleted.
  'projects/*/api/local-php-security-checker',
  'templates/php-api/local-php-security-checker',
  // The OpenAPI spec each API exports (export-openapi), committed on purpose:
  // the SDKs are generated from it. tera's was up to 1.2 MiB in 2025-2026.
  'projects/*/api/openapi_docs.json',
];

export const description = 'No git-tracked file is over 1 MiB, except the allowlisted ones';

export default async function check({ root }) {
  function git(args, input) {
    return execFileSync('git', args, { cwd: root, encoding: 'utf8', input, maxBuffer: 1 << 26 });
  }

  // The index, as it would be committed: `<mode> <object> <stage>\t<path>`.
  const entries = git(['ls-files', '--stage', '-z'])
    .split('\0')
    .filter(Boolean)
    .map((line) => {
      const tab = line.indexOf('\t');
      const [mode, object] = line.slice(0, tab).split(' ');
      return { mode, object, path: line.slice(tab + 1) };
    })
    // A submodule's commit is not an object of this repository.
    .filter(({ mode }) => mode !== '160000');

  const objects = [...new Set(entries.map(({ object }) => object))];
  const sizes = new Map(
    git(['cat-file', '--batch-check=%(objectname) %(objectsize)'], `${objects.join('\n')}\n`)
      .trim()
      .split('\n')
      .map((line) => line.split(' '))
      .map(([object, size]) => [object, Number(size)]),
  );

  const tooBig = entries
    .filter(({ object }) => sizes.get(object) > LIMIT)
    .filter(({ path }) => !ALLOWED.some((pattern) => matchesGlob(path, pattern)))
    .map(
      ({ object, path }) =>
        `${path} is ${(sizes.get(object) / LIMIT).toFixed(1)} MiB: keep it out of git, or ` +
        `allow it in ${SELF}, with the reason`,
    );

  const stale = ALLOWED.filter(
    (pattern) => !entries.some(({ path }) => matchesGlob(path, pattern)),
  ).map((pattern) => `allowlist entry ${pattern} matches no tracked file: remove it from ${SELF}`);

  return [...tooBig, ...stale];
}
