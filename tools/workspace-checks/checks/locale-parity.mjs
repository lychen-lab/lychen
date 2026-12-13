// A French map (fr-FR, the default language) and its English one (en-US) sit side by side, and a
// key that one of them lacks shows as a raw key on screen. A TypeScript English map ends with
// `satisfies typeof frFr`, so its project's typecheck fails on a missing or extra key. A JSON map
// (the older form, loaded with import.meta.glob) cannot carry the type, so this check compares
// the keys of a JSON pair itself. It fails on a git-tracked French map without its English one
// next to it, the reverse, an en-US.ts that is not typed from its fr-FR.ts, and a JSON pair whose
// keys differ.

import { execFileSync } from 'node:child_process';
import { readFileSync } from 'node:fs';
import { join, posix } from 'node:path';

export const description = 'Every en-US locale map has exactly the keys of the fr-FR next to it';

const TYPE_IMPORT = /^import type frFr from '\.\/fr-FR';$/m;
const SATISFIES = /\} satisfies typeof frFr;\s*$/;

export default async function check({ root }) {
  const files = execFileSync(
    'git',
    ['ls-files', '-z', '--', '*/fr-FR.ts', '*/en-US.ts', '*/fr-FR.json', '*/en-US.json'],
    { cwd: root, encoding: 'utf8', maxBuffer: 1 << 26 },
  )
    .split('\0')
    .filter(Boolean);
  const tracked = new Set(files);

  const errors = [];
  for (const file of files) {
    // Git's paths, with forward slashes on every OS: posix, not the platform's path module.
    const dir = posix.dirname(file);
    const extension = posix.extname(file);
    const french = posix.join(dir, `fr-FR${extension}`);
    const english = posix.join(dir, `en-US${extension}`);
    if (file === french) {
      if (!tracked.has(english)) {
        errors.push(`${file} has no en-US${extension} next to it: add the English map`);
      }
      continue;
    }
    if (!tracked.has(french)) {
      errors.push(`${file} has no fr-FR${extension} next to it: the French map is the default one`);
      continue;
    }
    if (extension === '.json') {
      errors.push(...jsonKeyErrors(root, french, english));
      continue;
    }
    const source = readFileSync(join(root, file), 'utf8');
    if (!TYPE_IMPORT.test(source) || !SATISFIES.test(source)) {
      errors.push(
        `${file} is not typed from its French map: import type frFr from './fr-FR', and end ` +
          'its default export with `} satisfies typeof frFr;`',
      );
    }
  }
  return errors;
}

// The keys that only one map of a JSON pair has, both ways.
function jsonKeyErrors(root, french, english) {
  const keys = {};
  for (const file of [french, english]) {
    try {
      keys[file] = new Set(leafKeys(JSON.parse(readFileSync(join(root, file), 'utf8'))));
    } catch (error) {
      return [`${file} is not valid JSON: ${error.message.replace(/\s+/g, ' ')}`];
    }
  }
  const errors = [];
  for (const [file, other] of [
    [english, french],
    [french, english],
  ]) {
    const missing = [...keys[other]].filter((key) => !keys[file].has(key));
    if (missing.length > 0) {
      errors.push(`${file} lacks keys that ${other} has: ${missing.join(', ')}`);
    }
  }
  return errors;
}

// The path of every text of a map, `nav.home` or `items.0.title` (an array's items by index).
function leafKeys(value, prefix = '') {
  if (value === null || typeof value !== 'object') {
    return [prefix];
  }
  return Object.entries(value).flatMap(([key, child]) =>
    leafKeys(child, prefix === '' ? key : `${prefix}.${key}`),
  );
}
