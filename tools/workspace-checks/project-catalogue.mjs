// Writes docs/projects.md, the catalogue of the monorepo's moon projects, from `moon query
// projects`: each project's id, path, layer, stack, tags and the `project.description` of its
// moon.yml, grouped by folder. Run it after adding a project or changing one of those fields:
//
//   moon run workspace-checks:project-catalogue
//
// The project-catalogue workspace check (checks/project-catalogue.mjs) renders the same file
// and fails when the committed one differs, or when a project has no description. Node's
// built-ins only, as the checks.

/* eslint-disable no-console -- a command line tool: its output is the report */

import { execFileSync } from 'node:child_process';
import { writeFileSync } from 'node:fs';
import { join, resolve } from 'node:path';
import { fileURLToPath } from 'node:url';

export const CATALOGUE = 'docs/projects.md';
export const COMMAND = 'moon run workspace-checks:project-catalogue';

// A plain comparison, so that the order never depends on the machine's locale.
function compare(a, b) {
  return a < b ? -1 : a > b ? 1 : 0;
}

// Every project, as the catalogue lists it.
export function readProjects(root) {
  // moon 2 prints JSON whatever the terminal: it has no --json flag.
  const { projects } = JSON.parse(
    execFileSync('moon', ['query', 'projects'], {
      cwd: root,
      encoding: 'utf8',
      maxBuffer: 1 << 28,
      stdio: ['ignore', 'pipe', 'pipe'],
    }),
  );
  return projects
    .map(({ id, source, layer, stack, config }) => ({
      id,
      source,
      layer,
      stack: stack === 'unknown' ? '' : stack,
      tags: config?.tags ?? [],
      description: config?.project?.description?.trim() ?? '',
    }))
    .sort((a, b) => compare(a.source, b.source));
}

// The folder a project is listed under: libs/<kind> for a library, else its top folder.
function groupOf(source) {
  const [top, kind] = source.split('/');
  return top === 'libs' ? `libs/${kind}` : top;
}

const GROUP_TITLES = { projects: 'Applications', libs: 'Libraries' };

function groupTitle(group) {
  const title = GROUP_TITLES[group.split('/')[0]] ?? 'Tooling';
  return `${title}: \`${group}/\``;
}

// Applications first, then the libraries, then the tooling.
function groupRank(group) {
  return group === 'projects' ? 0 : group.startsWith('libs/') ? 1 : 2;
}

// A table cell's text: Markdown would take a pipe for a column break and a star for emphasis,
// and Prettier escapes every star.
function cell(text) {
  return text.replaceAll('\\', '\\\\').replaceAll('|', '\\|').replaceAll('*', '\\*');
}

// A cell's width in characters (code points), as Prettier counts it for the text used here.
function width(text) {
  return [...text].length;
}

// A table aligned as Prettier writes it (every cell padded to its column's width, at least 3),
// so that formatting the file on save changes nothing.
function table(header, rows) {
  const widths = header.map((_, column) =>
    Math.max(3, ...[header, ...rows].map((row) => width(row[column]))),
  );
  function line(row) {
    const cells = row.map((text, column) => text + ' '.repeat(widths[column] - width(text)));
    return `| ${cells.join(' | ')} |`;
  }
  return [line(header), line(widths.map((size) => '-'.repeat(size))), ...rows.map(line)];
}

export function renderCatalogue(projects) {
  const groups = Map.groupBy(projects, ({ source }) => groupOf(source));
  const order = [...groups.keys()].sort((a, b) => groupRank(a) - groupRank(b) || compare(a, b));

  const lines = [
    '# Projects',
    '',
    `Generated from \`moon query projects\` by \`${COMMAND}\`: edit the`,
    'moon.yml files and rerun it, never this file. The `project-catalogue` workspace check fails',
    'when this file is out of date or a project has no description.',
    '',
    // No project count: two branches that each add a project would merge it cleanly, and wrong.
    'The moon projects of the monorepo, by folder, each with the `project.description`, `layer`,',
    "`stack` and `tags` of its moon.yml. The libraries' layer tags (`foundation`, `ui-core`…) are",
    'the component layers of [docs/conventions/frontend.md](conventions/frontend.md).',
  ];
  for (const group of order) {
    const rows = groups
      .get(group)
      .map(({ id, source, layer, stack, tags, description }) => [
        `\`${id}\``,
        cell(description),
        `[${source}](../${source}/)`,
        layer,
        stack,
        tags.join(', '),
      ]);
    lines.push(
      '',
      `## ${groupTitle(group)}`,
      '',
      ...table(['Project', 'Description', 'Path', 'Layer', 'Stack', 'Tags'], rows),
    );
  }
  return `${lines.join('\n')}\n`;
}

if (import.meta.main) {
  const root = resolve(process.argv[2] ?? fileURLToPath(new URL('../..', import.meta.url)));
  writeFileSync(join(root, CATALOGUE), renderCatalogue(readProjects(root)));
  console.log(`Wrote ${CATALOGUE}`);
}
