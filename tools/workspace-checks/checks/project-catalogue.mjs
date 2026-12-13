// docs/projects.md lists every moon project with the `project.description` of its moon.yml,
// its layer, stack and tags, as ../project-catalogue.mjs writes it from `moon query projects`.
// This check fails on:
// - a project without a description, or with one on several lines (a table cell);
// - a docs/projects.md that differs from what the script writes now: a project added, removed
//   or moved, a description, layer, stack or tag changed, without the file regenerated.

import { existsSync, readFileSync } from 'node:fs';
import { join } from 'node:path';
import { CATALOGUE, COMMAND, readProjects, renderCatalogue } from '../project-catalogue.mjs';

export const description =
  'Every project has a one-line description in its moon.yml, and docs/projects.md lists them all';

export default async function check({ root }) {
  const projects = readProjects(root);
  const errors = [];

  for (const { id, source, description } of projects) {
    if (description === '') {
      errors.push(
        `${id} (${source}/moon.yml) has no description: add \`project: { description: … }\`, one line on what it is for`,
      );
    } else if (description.includes('\n')) {
      errors.push(`${id} (${source}/moon.yml): its description must fit on one line`);
    }
  }

  const path = join(root, CATALOGUE);
  const expected = renderCatalogue(projects);
  if (!existsSync(path)) {
    errors.push(`${CATALOGUE} is missing: run \`${COMMAND}\` and commit it`);
  } else if (readFileSync(path, 'utf8') !== expected) {
    errors.push(`${CATALOGUE} is out of date: run \`${COMMAND}\` and commit it`);
  }

  return errors;
}
