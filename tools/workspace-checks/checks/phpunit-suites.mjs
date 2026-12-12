// The QG runs an API's PHPUnit tests by testsuite: its test matrix (.github/workflows/qg.yml) runs
// test-functional and test-security, which pass --testsuite (.moon/tasks/tag-symfony.yml), so a
// test file that none of those suites covers (a new tests/Integration, a suite of its own) passes
// the QG without ever running. For every moon project with a PHPUnit config, this check reads the
// PHPUnit runs of the project's tasks that the QG runs, and fails on:
// - a tests/**/*Test.php that none of those runs covers;
// - a task that runs PHPUnit in CI (runInCI) but that the QG's matrix leaves out;
// - a run or a config that selects tests in a way this check does not follow (--filter, --group,
//   -c, <groups>…), since it can then not tell which tests run;
// - a suite directory that does not exist (PHPUnit 13 stops any run of that suite, `test`'s run of
//   them all included).
// It follows --testsuite, --exclude-testsuite, path arguments (which replace the suites), the
// config's defaultTestSuite, and each suite's <directory> (prefix, suffix, * and ** wildcards),
// <file> and <exclude>. Give an option's value after `=` (--log-junit=junit.xml): after a space,
// the check reads it as a test path.
import { execFileSync } from 'node:child_process';
import { existsSync, readFileSync, readdirSync, statSync } from 'node:fs';
import { basename, join, posix, relative, sep } from 'node:path';

export const description =
  'Every PHPUnit test (tests/**/*Test.php) belongs to a testsuite that the QG runs';

// In PHPUnit's order, without phpunit.xml: it is a local, uncommitted override.
const CONFIG_FILES = ['phpunit.dist.xml', 'phpunit.xml.dist'];
const TEST_SUFFIX = 'Test.php';
const QG_WORKFLOW = '.github/workflows/qg.yml';
// PHPUnit options that select tests (or run none) in a way this check does not follow. The
// --list-* options run no test either.
const UNFOLLOWED_OPTIONS = new Set([
  '--filter',
  '--exclude-filter',
  '--group',
  '--exclude-group',
  '--covers',
  '--uses',
  '--requires-php-extension',
  '--test-suffix',
  '--test-files-file',
  '--test-id-filter-file',
  '--run-test-id',
  '--configuration',
  '-c',
  '--no-configuration',
]);

export default async function check({ root }) {
  try {
    const projects = moon(root, ['query', 'projects'])
      .projects.map(({ id, source }) => ({ id, source, dir: join(root, source) }))
      .map((project) => ({ ...project, config: findConfig(project.dir) }))
      .filter((project) => project.config);
    if (projects.length === 0) {
      return [];
    }
    const qg = qgTasks(root);
    const ids = projects.map(({ id }) => id).join(',');
    const { tasks } = moon(root, ['query', 'tasks', `project=[${ids}]`]);

    return projects.flatMap((project) =>
      checkProject(project, Object.values(tasks[project.id] ?? {}), qg),
    );
  } catch (error) {
    return [error.message];
  }
}

function checkProject({ source, dir, config }, tasks, qg) {
  const configPath = posix.join(source, config);
  const { defaultSuites, suites, groups } = parseConfig(readFileSync(join(dir, config), 'utf8'));
  const errors = suites.flatMap(({ name, directories }) =>
    directories
      // PHPUnit checks no directory with a wildcard (a glob, which may match nothing).
      .filter(({ path }) => !path.includes('*') && !existsSync(join(dir, path)))
      .map(
        ({ path }) =>
          `${configPath}: testsuite "${name}" lists ${path}, which does not exist (PHPUnit 13 stops on a missing directory: declare a suite with its first test).`,
      ),
  );
  if (groups) {
    errors.push(
      `${configPath}: <groups> selects tests in a way this check does not follow, so it cannot tell which tests the QG runs.`,
    );
  }

  const runs = [];
  for (const task of tasks) {
    const run = phpunitRun(task);
    if (!run) {
      continue;
    }
    if (!qg.has(task.id)) {
      errors.push(
        `${task.target} runs PHPUnit in CI, but no QG job runs ${task.id}: add it to the test matrix of ${QG_WORKFLOW}, or set its runInCI to false.`,
      );
      continue;
    }
    if (run.unfollowed.length > 0) {
      errors.push(
        `${task.target} passes ${run.unfollowed.join(', ')} to PHPUnit, which this check does not follow, so it cannot tell which tests the QG runs.`,
      );
    }
    // Counted as covering its suites even then: the error above already fails the check, and
    // reporting its tests as missed too would only repeat it.
    runs.push({ ...run, suites: run.suites ?? defaultSuites });
  }

  const missed = new Map();
  for (const file of testFiles(dir)) {
    if (!runs.some((run) => runCovers(run, suites, file))) {
      // Grouped by the directory under tests/ (or the file itself, at its root).
      const parts = file.split('/');
      const group = parts.length > 2 ? `${parts[0]}/${parts[1]}/` : file;
      missed.set(group, [...(missed.get(group) ?? []), file]);
    }
  }
  const ran =
    runs.length === 0
      ? 'the QG runs no PHPUnit task of the project'
      : `the QG runs ${runs.map(describeRun).join('; ')}`;
  // The suites that a run selects but the config does not declare (PHPUnit skips them).
  const declared = new Set(suites.map(({ name }) => name));
  const undeclared = [...new Set(runs.flatMap((run) => run.suites ?? []))].filter(
    (name) => !declared.has(name),
  );
  for (const [group, files] of missed) {
    const what = group.endsWith('/') ? `${files.length} test file(s), e.g. ${files[0]},` : 'a test';
    errors.push(
      `${posix.join(source, group)}: ${what} in no testsuite that the QG runs (${ran}). ${advice(group, files[0], suites, undeclared, configPath)}`,
    );
  }

  return errors;
}

// How to bring the missed tests of a group into the QG.
function advice(group, file, suites, undeclared, configPath) {
  const name = undeclared.find((suite) => group.toLowerCase() === `tests/${suite}/`);
  if (name) {
    return `Declare testsuite "${name}" over ${group.slice(0, -1)} in ${configPath}: the QG already selects it.`;
  }
  const idle = suites.filter((suite) => suiteCovers(suite, file)).map(({ name: id }) => `"${id}"`);
  if (idle.length > 0) {
    return `Testsuite ${idle.join(', ')} covers it, but no task of the QG selects it: add it to a --testsuite in .moon/tasks/tag-symfony.yml.`;
  }

  return `Add it to a testsuite that the QG runs, in ${configPath}.`;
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

// The task ids that the QG runs (`moon ci :<id>`): the items of its matrix lists (`- test`) and
// the targets of its static jobs (`tasks: ':lint'`).
function qgTasks(root) {
  const workflow = readFileSync(join(root, QG_WORKFLOW), 'utf8');

  return new Set(
    [
      ...workflow.matchAll(/^\s*-\s+([\w-]+)\s*(?:#.*)?$/gm),
      ...workflow.matchAll(/(?<=^|[\s'"]):([\w-]+)/gm),
    ].map(([, id]) => id),
  );
}

function findConfig(dir) {
  return CONFIG_FILES.find((file) => existsSync(join(dir, file)));
}

// A PHPUnit config's defaultTestSuite, whether it has <groups>, and its <testsuite> elements: their
// <directory> (with its prefix and suffix), <file> and <exclude> paths, relative to its directory.
function parseConfig(xml) {
  const body = xml.replace(/<!--[\s\S]*?-->/g, '');
  const root = body.match(/<phpunit\b([^>]*)>/)?.[1] ?? '';

  return {
    defaultSuites: suiteList(attribute(root, 'defaultTestSuite')),
    groups: /<groups\b/.test(body),
    suites: [...body.matchAll(/<testsuite\b([^>]*)>([\s\S]*?)<\/testsuite>/g)].map(
      ([, attributes, inner]) => ({
        name: attribute(attributes, 'name') ?? '',
        directories: elements(inner, 'directory').map(({ attributes: directory, path }) => ({
          path,
          prefix: attribute(directory, 'prefix') ?? '',
          suffix: attribute(directory, 'suffix') ?? TEST_SUFFIX,
        })),
        files: elements(inner, 'file').map(({ path }) => path),
        excludes: elements(inner, 'exclude').map(({ path }) => path),
      }),
    ),
  };
}

function elements(xml, tag) {
  return [...xml.matchAll(new RegExp(`<${tag}\\b([^>]*)>([^<]*)</${tag}>`, 'g'))].map(
    ([, attributes, path]) => ({ attributes, path: normalize(path) }),
  );
}

// As PHPUnit's TestSuiteMapper: a listed <file> runs whatever the excludes, which only apply to
// the directories.
function suiteCovers({ directories, files, excludes }, file) {
  if (files.includes(file)) {
    return true;
  }
  if (excludes.some((path) => matches(file, path))) {
    return false;
  }

  return directories.some(
    ({ path, prefix, suffix }) =>
      matches(file, path) && basename(file).startsWith(prefix) && file.endsWith(suffix),
  );
}

// Path arguments replace the config's suites (PHPUnit's TestSuiteBuilder).
function runCovers({ suites: selected, excluded, paths }, suites, file) {
  if (paths) {
    return paths.some((path) => matches(file, path));
  }

  return suites
    .filter(({ name }) => (!selected || selected.includes(name)) && !excluded.includes(name))
    .some((suite) => suiteCovers(suite, file));
}

// What a task that runs in CI gives PHPUnit: the suites of --testsuite (null: the config's
// default, or every suite), those of --exclude-testsuite, the path arguments, and the options this
// check does not follow. Null when the task does not run PHPUnit in CI.
function phpunitRun(task) {
  const runInCI = task.options?.runInCI;
  if (runInCI === false || runInCI === 'skip') {
    return null;
  }
  const argv = [task.command, ...(task.args ?? []), ...(task.script ?? '').split(/\s+/)].filter(
    Boolean,
  );
  const binary = argv.findIndex((arg) => basename(arg) === 'phpunit');
  if (binary === -1) {
    return null;
  }

  const run = { target: task.target, suites: null, excluded: [], paths: [], unfollowed: [] };
  const args = argv.slice(binary + 1);
  for (let index = 0; index < args.length; index++) {
    const arg = args[index];
    if (!arg.startsWith('-')) {
      run.paths.push(normalize(arg));
      continue;
    }
    const equals = arg.indexOf('=');
    const name = equals === -1 ? arg : arg.slice(0, equals);
    if (name === '--testsuite' || name === '--exclude-testsuite' || name === '-d') {
      // The value after `=` or in the next argument. The last one wins, as in PHPUnit.
      const value = equals === -1 ? args[++index] : arg.slice(equals + 1);
      if (name === '--testsuite') {
        run.suites = suiteList(value);
      } else if (name === '--exclude-testsuite') {
        run.excluded = suiteList(value) ?? [];
      }
    } else if (UNFOLLOWED_OPTIONS.has(name) || name.startsWith('--list-')) {
      run.unfollowed.push(name);
    }
  }

  return { ...run, paths: run.paths.length > 0 ? run.paths : null };
}

function describeRun({ target, suites, excluded, paths }) {
  if (paths) {
    return `${paths.join(', ')} in ${target}`;
  }
  const what = suites ? `testsuite ${suites.join(', ')}` : 'every testsuite';
  const but = excluded.length > 0 ? ` excluding ${excluded.join(', ')}` : '';

  return `${what}${but} in ${target}`;
}

// The project's tests/**/*Test.php, relative to the project.
function testFiles(dir) {
  const found = [];
  function walk(path) {
    for (const entry of readdirSync(path, { withFileTypes: true })) {
      const child = join(path, entry.name);
      if (entry.isDirectory()) {
        walk(child);
      } else if (entry.isFile() && entry.name.endsWith(TEST_SUFFIX)) {
        found.push(relative(dir, child).split(sep).join('/'));
      }
    }
  }
  if (isDirectory(join(dir, 'tests'))) {
    walk(join(dir, 'tests'));
  }

  return found.sort();
}

// A comma-separated list of suite names, split as PHPUnit splits it: null when empty.
function suiteList(value) {
  const names = (value ?? '').split(',').filter(Boolean);

  return names.length > 0 ? names : null;
}

function attribute(attributes, name) {
  return attributes.match(new RegExp(`\\b${name}="([^"]*)"`))?.[1];
}

function normalize(path) {
  return posix.normalize(path.trim().replaceAll('\\', '/')).replace(/\/$/, '');
}

// Whether the file is the path or under it, the path read as PHPUnit reads it (PHP's glob, plus
// its globstar): * and ? match within one segment, ** any number of directories, none included.
function matches(file, path) {
  if (path === '.') {
    return true;
  }
  const pattern = path.replace(/^\*\*\/|\/\*\*(?=\/|$)|\*|\?|[.+^${}()|[\]\\]/g, (token) => {
    switch (token) {
      case '**/':
        return '(?:[^/]+/)*';
      case '/**':
        return '(?:/[^/]+)*';
      case '*':
        return '[^/]*';
      case '?':
        return '[^/]';
      default:
        return `\\${token}`;
    }
  });

  return new RegExp(`^${pattern}(?:/|$)`).test(file);
}

function isDirectory(path) {
  return existsSync(path) && statSync(path).isDirectory();
}
