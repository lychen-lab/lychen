// A PHP library (libs/php) has no PHPStan config of its own: one API analyses it, its
// phpstan.dist.neon listing the library's code through vendor/lychen/<lib>/ (the API's link to
// the library), under that API's level and baseline. Without this check, a new library would get
// `format` only and escape PHPStan unnoticed. For every moon project of language php and layer
// library, it fails on:
// - a hand-written PHP file that the `paths` of no project's phpstan.dist.neon cover (JanePHP's
//   generated/ code and the SDKs' generator config, jane-openapi.php, excepted);
// - a library that several projects analyse: its errors would land in several baselines;
// - a project that analyses a library without declaring it in its moon.yml dependsOn: its lint
//   would not rerun when the library changes (`project://^` follows the direct dependencies);
// - a vendor/lychen/ entry of `paths` that covers no file of a library (renamed or deleted).
// It reads `paths` as a block list (`- path`, one per line), the form every config uses.
import { execFileSync } from 'node:child_process';
import { existsSync, readFileSync } from 'node:fs';
import { join, posix } from 'node:path';

export const description =
  'Every PHP library is analysed by PHPStan, through the phpstan.dist.neon of one API that depends on it';

const CONFIG = 'phpstan.dist.neon';
const VENDOR = 'vendor/lychen/';
// Relative to the library: not its own code.
const SKIPPED = [/(?:^|\/)generated\//, /^jane-openapi\.php$/];

export default async function check({ root }) {
  try {
    const { projects } = moon(root, ['query', 'projects']);
    const analysers = projects
      .filter(({ source }) => existsSync(join(root, source, CONFIG)))
      .map((project) => ({
        ...project,
        config: posix.join(project.source, CONFIG),
        paths: neonPaths(readFileSync(join(root, project.source, CONFIG), 'utf8')),
      }));
    const errors = analysers
      .filter(({ paths }) => paths === null)
      .map(
        ({ config }) =>
          `${config}: its \`paths\` are not a block list (\`- path\`, one per line), which this check reads.`,
      );
    const libraries = projects
      .filter(({ language, layer }) => language === 'php' && layer === 'library')
      .map((project) => ({ ...project, files: phpFiles(root, project.source) }))
      .filter(({ files }) => files.length > 0);

    const used = new Set();
    for (const library of libraries) {
      errors.push(...checkLibrary(root, library, analysers, used));
    }
    for (const { config, paths } of analysers) {
      for (const path of paths ?? []) {
        if (path.startsWith(VENDOR) && !used.has(`${config}\0${path}`)) {
          errors.push(
            `${config} lists ${path}, which covers no hand-written PHP file of a library: remove it, or fix it after a rename.`,
          );
        }
      }
    }

    return errors;
  } catch (error) {
    return [error.message];
  }
}

function checkLibrary(root, { id, source, files }, analysers, used) {
  const name = packageName(root, source);
  if (!name?.startsWith('lychen/')) {
    return [
      `${source}/composer.json: no lychen/<lib> package name, so no API can analyse it through vendor/lychen/<lib>/.`,
    ];
  }

  const owners = new Map();
  const missed = new Map();
  for (const file of files) {
    const target = `${VENDOR}${name.slice('lychen/'.length)}/${file}`;
    let covered = false;
    for (const analyser of analysers) {
      const path = (analyser.paths ?? []).find(
        (entry) => target === entry || target.startsWith(`${entry}/`),
      );
      if (path) {
        covered = true;
        owners.set(analyser.id, analyser);
        used.add(`${analyser.config}\0${path}`);
      }
    }
    if (!covered) {
      // Grouped by the library's top directory (or the file itself, at its root).
      const top = file.includes('/') ? `${file.slice(0, file.indexOf('/'))}/` : file;
      missed.set(top, [...(missed.get(top) ?? []), file]);
    }
  }

  const errors = [];
  const where =
    owners.size === 1
      ? `${[...owners.values()][0].config}, which analyses the rest of ${name}`
      : `the phpstan.dist.neon of one API that depends on ${id} (one that uses its traits, if it has any: PHPStan analyses a trait only through the classes that use it)`;
  for (const [top, missedFiles] of missed) {
    const what = top.endsWith('/')
      ? `${missedFiles.length} PHP file(s), e.g. ${missedFiles[0]},`
      : 'a PHP file';
    errors.push(
      `${posix.join(source, top)}: ${what} analysed by no API. Add ${VENDOR}${name.slice('lychen/'.length)}/${top} to the paths of ${where}.`,
    );
  }
  if (owners.size > 1) {
    const configs = [...owners.values()].map(({ config }) => config).join(', ');
    errors.push(
      `${source}: ${name} is analysed by ${configs}. Keep it in one of them, so that its errors land in one baseline.`,
    );
  }
  for (const owner of owners.values()) {
    if (!(owner.dependencies ?? []).some((dependency) => dependency.id === id)) {
      errors.push(
        `${owner.config} analyses ${name}, but ${owner.id} does not declare ${id} in its moon.yml dependsOn, so its lint does not rerun when the library changes.`,
      );
    }
  }

  return errors;
}

// The `paths` of a PHPStan config: its entries, relative to the config's directory and without
// a trailing slash, or null when they are not a block list. Empty when the config has none.
function neonPaths(neon) {
  const lines = neon.split('\n');
  const start = lines.findIndex((line) => /^\s+paths:/.test(line));
  if (start === -1) {
    return [];
  }
  if (!/^\s+paths:\s*(?:#.*)?$/.test(lines[start])) {
    return null;
  }

  const indent = lines[start].search(/\S/);
  const paths = [];
  for (const line of lines.slice(start + 1)) {
    if (/^\s*(?:#.*)?$/.test(line)) {
      continue;
    }
    if (line.search(/\S/) <= indent) {
      break;
    }
    const entry = line.match(/^\s*-\s+(.*?)\s*(?:#.*)?$/)?.[1];
    if (entry) {
      paths.push(posix.normalize(entry.replace(/^(['"])(.*)\1$/, '$2')).replace(/^\.\/|\/$/g, ''));
    }
  }

  return paths;
}

// The library's PHP files that git tracks or would add (not those it ignores, such as vendor/),
// relative to the library.
function phpFiles(root, source) {
  const output = execFileSync(
    'git',
    ['ls-files', '-z', '--cached', '--others', '--exclude-standard', '--', source],
    { cwd: root, encoding: 'utf8', maxBuffer: 1 << 26 },
  );

  return [
    ...new Set(
      output
        .split('\0')
        .filter((path) => path.endsWith('.php') && existsSync(join(root, path)))
        .map((path) => posix.relative(source, path))
        .filter((file) => !SKIPPED.some((pattern) => pattern.test(file))),
    ),
  ].sort();
}

function packageName(root, source) {
  const file = join(root, source, 'composer.json');

  return existsSync(file) ? JSON.parse(readFileSync(file, 'utf8')).name : undefined;
}

// moon 2 has no --json: `moon query` prints JSON when its output is not a terminal.
function moon(root, args) {
  let output;
  try {
    output = execFileSync('moon', args, {
      cwd: root,
      encoding: 'utf8',
      maxBuffer: 1 << 28,
      stdio: ['ignore', 'pipe', 'pipe'],
    });
  } catch (error) {
    throw new Error(`moon ${args.join(' ')} failed: ${error.message}`, { cause: error });
  }

  return JSON.parse(output);
}
