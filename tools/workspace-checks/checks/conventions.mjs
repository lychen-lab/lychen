// A convention (docs/conventions/<name>.md) reaches Claude Code only through its link in
// .claude/rules/, when a file that its `paths` match is read. A pattern that matches nothing, or a
// missing link, fails nowhere else: the rule just stops being read. Fails on a convention:
// - without a `paths` block list in its first lines (`- '<glob>'`, one per line);
// - with a pattern that matches no tracked file (a folder moved or renamed);
// - without its link, or that the root CLAUDE.md or docs/README.md does not list;
// and on a link of .claude/rules/ to a convention that does not exist.
import { execFileSync } from 'node:child_process';
import { lstatSync, readdirSync, readFileSync, readlinkSync } from 'node:fs';
import { join, matchesGlob, posix } from 'node:path';

const DOCS = 'docs/conventions';
const RULES = '.claude/rules';

export const description =
  'Every convention has paths that match files, its link in .claude/rules/, and is listed';

export default async function check({ root }) {
  const files = execFileSync(
    'git',
    ['ls-files', '-z', '--cached', '--others', '--exclude-standard'],
    {
      cwd: root,
      encoding: 'utf8',
      maxBuffer: 1 << 26,
    },
  )
    .split('\0')
    .filter(Boolean);
  const conventions = readdirSync(join(root, DOCS)).filter((name) => name.endsWith('.md'));
  const rules = readdirSync(join(root, RULES));
  const claude = readFileSync(join(root, 'CLAUDE.md'), 'utf8');
  const index = readFileSync(join(root, 'docs/README.md'), 'utf8');
  const errors = [];

  for (const name of conventions) {
    const convention = `${DOCS}/${name}`;
    const patterns = readPaths(readFileSync(join(root, convention), 'utf8'));
    if (patterns.length === 0) {
      errors.push(
        `${convention}: start it with the \`paths\` it applies to (- '<glob>', one per line).`,
      );
    }
    for (const pattern of patterns) {
      if (!files.some((file) => matchesGlob(file, pattern))) {
        errors.push(`${convention}: \`${pattern}\` matches no file.`);
      }
    }
    if (!rules.includes(name)) {
      errors.push(`${convention}: link it, ln -s ../../${convention} ${RULES}/`);
    }
    if (!claude.includes(`(${convention})`)) {
      errors.push(`${convention}: list it in CLAUDE.md.`);
    }
    if (!index.includes(`(conventions/${name})`)) {
      errors.push(`${convention}: list it in docs/README.md.`);
    }
  }

  for (const name of rules) {
    const path = join(root, RULES, name);
    const target = lstatSync(path).isSymbolicLink()
      ? posix.join(RULES, readlinkSync(path))
      : undefined;
    if (target !== `${DOCS}/${name}` || !conventions.includes(name)) {
      errors.push(
        `${RULES}/${name}: must be a link to the convention of the same name in ${DOCS}/.`,
      );
    }
  }
  return errors;
}

/** The `paths` of the front matter: a block list, one glob per line. */
function readPaths(text) {
  const [, frontMatter] = text.match(/^---\n([\s\S]*?)\n---\n/) ?? [];
  const [, list] = frontMatter?.match(/^paths:\n((?: +- .+\n?)+)/m) ?? [];
  return (list ?? '')
    .split('\n')
    .map((line) => line.match(/^ +- '?(.+?)'?$/)?.[1])
    .filter(Boolean);
}
