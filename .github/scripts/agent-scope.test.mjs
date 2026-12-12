// node --test .github/scripts/agent-scope.test.mjs (QG's `Scope | Myko agent` job runs it on every
// PR).

import assert from 'node:assert/strict';
import { execFileSync, spawnSync } from 'node:child_process';
import { mkdirSync, mkdtempSync, readFileSync, rmSync, writeFileSync } from 'node:fs';
import { tmpdir } from 'node:os';
import { dirname, join } from 'node:path';
import { test } from 'node:test';
import { fileURLToPath } from 'node:url';

import { findOutOfScope, globToRegExp, parseNumstat } from './agent-scope.mjs';

const SCRIPT = fileURLToPath(new URL('agent-scope.mjs', import.meta.url));
const MYKO_SCOPE_FILE = 'projects/myko/agent-scope.json';
const mykoScope = JSON.parse(
  readFileSync(fileURLToPath(new URL(`../../${MYKO_SCOPE_FILE}`, import.meta.url)), 'utf8'),
);

// Changed files, as [path, deleted lines].
function changes(...files) {
  return files.map(([path, deleted = 0]) => ({ path, deleted }));
}

function checkMyko(...files) {
  return findOutOfScope(mykoScope, changes(...files), MYKO_SCOPE_FILE);
}

test('globs match within a segment with *, across segments with **', () => {
  assert.ok(globToRegExp('projects/myko/**').test('projects/myko/app/src/main.ts'));
  assert.ok(!globToRegExp('projects/myko/**').test('projects/mykology/app/main.ts'));
  assert.ok(globToRegExp('.github/workflows/*myko*').test('.github/workflows/myko-e2e.yml'));
  assert.ok(!globToRegExp('.github/workflows/*myko*').test('.github/workflows/old/myko.yml'));
  assert.ok(globToRegExp('libs/**/myko/*.ts').test('libs/myko/index.ts'));
  assert.ok(globToRegExp('libs/**/myko/*.ts').test('libs/vue/a/myko/index.ts'));
  assert.ok(!globToRegExp('yarn.lock').test('yarn-lock'));
  assert.ok(!globToRegExp('CLAUDE.md').test('projects/espace/CLAUDE.md'));
});

test('Myko scope: a PR within its paths passes', () => {
  assert.deepEqual(
    checkMyko(
      ['projects/myko/app/src/views/home/View.vue', 12],
      ['projects/myko/api/src/Entity/Zone.php'],
      ['libs/typescript/front-model-business/mushroom/Zone.ts'],
      ['libs/typescript/myko-api-sdk/generated/myko-api/types.gen.ts', 40],
      ['libs/php/myko-api-sdk/generated/Client.php', 25],
      ['libs/vue/myko-api/endpoint/zone/get-zones/useGetZones.ts'],
      ['libs/assets/myko/logo.svg', null],
      ['docs/myko/screens.md', 3],
      ['docs/myko/spec.fr.md'],
      ['yarn.lock', 2],
      ['tsconfig.json'],
      ['CLAUDE.md'],
      ['projects/common/rabbitmq/subscriptions.conf'],
    ),
    [],
  );
});

test('Myko scope: shared code is outside it', () => {
  assert.deepEqual(
    checkMyko(
      ['libs/vue/components-core/button/Button.vue'],
      ['libs/typescript/front-model-business/area/AreaProposal.ts'],
      ['libs/typescript/api-client/src/createApiClient.ts'],
      ['libs/php/api/src/State/WorkflowDefinitionProvider.php'],
      ['projects/espace/app/src/main.ts'],
      ['.moon/tasks/frontend.yml'],
      ['.github/workflows/qg.yml'],
      ['.github/workflows/myko-e2e.yml'],
      ['docs/conventions/api-front-libs.md'],
      ['docs/getting-started.md'],
      ['package.json'],
    ),
    [
      'libs/vue/components-core/button/Button.vue: outside the scope',
      'libs/typescript/front-model-business/area/AreaProposal.ts: outside the scope',
      'libs/typescript/api-client/src/createApiClient.ts: outside the scope',
      'libs/php/api/src/State/WorkflowDefinitionProvider.php: outside the scope',
      'projects/espace/app/src/main.ts: outside the scope',
      '.moon/tasks/frontend.yml: outside the scope',
      '.github/workflows/qg.yml: outside the scope',
      '.github/workflows/myko-e2e.yml: outside the scope',
      'docs/conventions/api-front-libs.md: outside the scope',
      'docs/getting-started.md: outside the scope',
      'package.json: outside the scope',
    ],
  );
});

test('Myko scope: a mixed PR reports only the files outside it', () => {
  assert.deepEqual(
    checkMyko(
      ['projects/myko/app/src/main.ts'],
      ['libs/vue/components-core/dialog/Dialog.vue', 4],
      ['libs/vue/myko/components/LogCard.vue'],
    ),
    ['libs/vue/components-core/dialog/Dialog.vue: outside the scope'],
  );
});

test('Myko scope: shared registration files and the spec take added lines only', () => {
  assert.deepEqual(
    checkMyko(
      ['CLAUDE.md', 1],
      ['tsconfig.json', null],
      ['projects/common/rabbitmq/subscriptions.conf'],
      ['docs/myko/spec.fr.md', 21],
    ),
    [
      'CLAUDE.md: only added lines are allowed (lines changed or removed: 1)',
      'tsconfig.json: only added lines are allowed (lines changed or removed: binary)',
      'docs/myko/spec.fr.md: only added lines are allowed (lines changed or removed: 21)',
    ],
  );
});

test('additionsOnly restricts a file that paths allows', () => {
  const scope = { paths: ['docs/**'], additionsOnly: ['docs/spec.md'] };
  assert.deepEqual(
    findOutOfScope(scope, changes(['docs/spec.md', 2], ['docs/notes.md', 2]), 'scope.json'),
    ['docs/spec.md: only added lines are allowed (lines changed or removed: 2)'],
  );
  assert.deepEqual(findOutOfScope(scope, changes(['docs/spec.md']), 'scope.json'), []);
});

test('Myko scope: its own scope file is never in scope', () => {
  assert.deepEqual(checkMyko([MYKO_SCOPE_FILE]), [
    `${MYKO_SCOPE_FILE}: the scope itself, which only a maintainer changes`,
  ]);
});

test('a scope without its keys allows nothing', () => {
  assert.deepEqual(findOutOfScope({ path: ['**'] }, changes(['a.ts']), 'scope.json'), [
    'a.ts: outside the scope',
  ]);
});

test('the Myko scope file lists globs', () => {
  for (const key of ['paths', 'additionsOnly']) {
    assert.ok(Array.isArray(mykoScope[key]), `${key} is a list`);
    assert.ok(
      mykoScope[key].every((glob) => typeof glob === 'string' && glob !== ''),
      `${key} holds globs`,
    );
  }
});

test('numstat records give each path and its deleted lines', () => {
  assert.deepEqual(parseNumstat('3\t0\tprojects/myko/a.ts\0-\t-\tlibs/assets/myko/logo.png\0'), [
    { path: 'projects/myko/a.ts', deleted: 0 },
    { path: 'libs/assets/myko/logo.png', deleted: null },
  ]);
  assert.throws(() => parseNumstat('projects/myko/a.ts\0'), /Unexpected git diff/);
});

test('the command checks a branch against the scope of its base', (t) => {
  const repo = mkdtempSync(join(tmpdir(), 'agent-scope-'));
  t.after(() => rmSync(repo, { recursive: true, force: true }));
  // Away from the machine's git configuration (signing, hooks).
  const env = { ...process.env, GIT_CONFIG_GLOBAL: '/dev/null', GIT_CONFIG_NOSYSTEM: '1' };
  function git(...args) {
    const identity = ['-c', 'user.name=test', '-c', 'user.email=test@example.com'];
    execFileSync('git', [...identity, ...args], { cwd: repo, env });
  }
  function write(path, content) {
    mkdirSync(dirname(join(repo, path)), { recursive: true });
    writeFileSync(join(repo, path), content);
  }
  function run() {
    return spawnSync(process.execPath, [SCRIPT, 'scope.json', 'main'], {
      cwd: repo,
      env,
      encoding: 'utf8',
    });
  }

  git('init', '--quiet', '--initial-branch=main');
  write('scope.json', JSON.stringify({ paths: ['app/**'], additionsOnly: ['README.md'] }));
  write('README.md', 'One\n');
  write('shared/lib.ts', 'export {};\n');
  git('add', '.');
  git('commit', '--quiet', '-m', 'base');
  git('switch', '--quiet', '-c', 'agent');

  write('app/main.ts', 'export {};\n');
  write('README.md', 'One\nTwo\n');
  git('add', '.');
  git('commit', '--quiet', '-m', 'within the scope');
  const within = run();
  assert.equal(within.status, 0, within.stderr);
  assert.match(within.stdout, /The 2 changed files are within scope\.json/);

  // Widening the scope in the same PR does not let it through.
  write('scope.json', JSON.stringify({ paths: ['**'], additionsOnly: [] }));
  git('mv', 'shared/lib.ts', 'app/lib.ts');
  git('commit', '--quiet', '-am', 'outside the scope');
  const outside = run();
  assert.equal(outside.status, 1);
  assert.match(outside.stderr, /2 of the 5 changed files are outside scope\.json/);
  assert.match(outside.stderr, /- scope\.json: the scope itself/);
  assert.match(outside.stderr, /- shared\/lib\.ts: outside the scope/);
});
