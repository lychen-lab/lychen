// Checks that a pull request only changes what an agent that merges its own PRs may change: Myko's
// night agent (projects/myko/CLAUDE.md, "Scope rules for agents"). QG's `Scope | Myko agent` job
// runs it; an agent runs it before pushing:
//
//   node .github/scripts/agent-scope.mjs projects/myko/agent-scope.json origin/main
//
// The scope file holds globs from the repository root (`*` within a path segment, `**` across
// segments): `paths`, which any change may touch, and `additionsOnly`, files a change may only add
// lines to, even under `paths`. It is read as on <base>, so a PR cannot widen its own scope, and a
// change to the scope file itself is always out of scope. QG runs this script as on the base too,
// but its job as the PR has it: a PR that removes or weakens that job is only caught by review.
// The changed files are those of `git diff <base>...HEAD`, a renamed file counting as a deletion
// and an addition. Node's built-ins only.

/* eslint-disable no-console -- a command line tool: its output is the report */

import { execFileSync } from 'node:child_process';
import { realpathSync } from 'node:fs';
import { posix } from 'node:path';
import { fileURLToPath } from 'node:url';

export function globToRegExp(glob) {
  let source = '';
  for (let i = 0; i < glob.length; i++) {
    if (glob.startsWith('**/', i)) {
      // `a/**/b` matches `a/b` too.
      source += '(?:.*/)?';
      i += 2;
    } else if (glob.startsWith('**', i)) {
      source += '.*';
      i += 1;
    } else if (glob[i] === '*') {
      source += '[^/]*';
    } else {
      source += glob[i].replace(/[\\^$.|?+()[\]{}]/, '\\$&');
    }
  }

  return new RegExp(`^${source}$`);
}

// The output of `git diff -z --numstat --no-renames`: `<added>\t<deleted>\t<path>` records ended
// by NUL, `-` as the counts of a binary file. Gives each path with its deleted lines (null for a
// binary file).
export function parseNumstat(output) {
  return output
    .split('\0')
    .filter(Boolean)
    .map((record) => {
      const [, deleted, path] = record.match(/^(?:\d+|-)\t(\d+|-)\t(.*)$/s) ?? [];
      if (path === undefined) {
        throw new Error(`Unexpected git diff --numstat record: ${JSON.stringify(record)}`);
      }

      return { path, deleted: deleted === '-' ? null : Number(deleted) };
    });
}

// One error per changed file the scope does not allow. `additionsOnly` comes before `paths`, so it
// can restrict one file of an allowed folder. A scope without `paths` or `additionsOnly` allows
// nothing there: a mistyped key fails the check rather than passing it.
export function findOutOfScope(scope, changes, scopeFile) {
  const anyChange = (scope.paths ?? []).map(globToRegExp);
  const additionsOnly = (scope.additionsOnly ?? []).map(globToRegExp);

  return changes.flatMap(({ path, deleted }) => {
    if (path === scopeFile) {
      return [`${path}: the scope itself, which only a maintainer changes`];
    }
    if (additionsOnly.some((glob) => glob.test(path))) {
      return deleted === 0
        ? []
        : [
            `${path}: only added lines are allowed (lines changed or removed: ${deleted ?? 'binary'})`,
          ];
    }
    if (anyChange.some((glob) => glob.test(path))) {
      return [];
    }

    return [`${path}: outside the scope`];
  });
}

function main(args) {
  if (args.length !== 2) {
    console.error('Usage: node .github/scripts/agent-scope.mjs <scope file> <base revision>');

    return 2;
  }
  const scopeFile = posix.normalize(args[0]);
  const base = args[1];
  function git(...gitArgs) {
    return execFileSync('git', gitArgs, { encoding: 'utf8', maxBuffer: 256 * 1024 * 1024 });
  }

  const scope = JSON.parse(git('show', `${base}:${scopeFile}`));
  const changes = parseNumstat(git('diff', '-z', '--numstat', '--no-renames', `${base}...HEAD`));
  const errors = findOutOfScope(scope, changes, scopeFile);

  if (errors.length > 0) {
    console.error(
      `${errors.length} of the ${changes.length} changed files are outside ${scopeFile} (as on ${base}):`,
    );
    for (const error of errors) {
      console.error(`  - ${error}`);
    }
    console.error('The agent does not merge this PR: it stays open for a maintainer to review.');

    return 1;
  }
  console.log(`The ${changes.length} changed files are within ${scopeFile} (as on ${base}).`);

  return 0;
}

if (process.argv[1] && realpathSync(process.argv[1]) === fileURLToPath(import.meta.url)) {
  process.exitCode = main(process.argv.slice(2));
}
