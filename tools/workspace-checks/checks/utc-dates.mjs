// Every date-time the APIs store is in UTC (docs/conventions/backend.md, Dates): its column is
// typed Types::DATETIME_UTC_IMMUTABLE (DATETIME_UTC_MUTABLE for a \DateTime), which converts the
// value to UTC before writing it and reads it back in UTC. Doctrine's other date-time types keep
// the wall clock of the value and drop its offset (`datetime`), or depend on the session's time
// zone (`datetimetz`). In the hand-written PHP of the APIs and the PHP libraries
// (projects/*/api/src, libs/php/*/src), this check fails on:
// - `Types::DATETIME_MUTABLE`, `DATETIME_IMMUTABLE`, `DATETIMETZ_MUTABLE` or
//   `DATETIMETZ_IMMUTABLE`, or the name of one of these types as a string literal: a column's
//   type, or the type a DBAL query binds a date with;
// - a #[ORM\Column] without `type:` on a property typed \DateTime, \DateTimeImmutable or
//   \DateTimeInterface: Doctrine infers `datetime` or `datetime_immutable` from it.
// A day without a time (Types::DATE_IMMUTABLE) has no time zone: it passes.
//
// It reads the code as the APIs write it: one attribute or declaration per line, the column
// attribute `#[ORM\Column(...)]`, before the property it maps (its other attributes and comments
// between them).

import { execFileSync } from 'node:child_process';
import { existsSync, readFileSync } from 'node:fs';
import { join } from 'node:path';

export const description =
  'Every date-time column and date parameter of the APIs is in UTC (Types::DATETIME_UTC_*)';

const RULE = 'docs/conventions/backend.md, Dates';
const LOCAL_CONSTANT = /\bTypes::DATETIME(?:TZ)?_(?:IM)?MUTABLE\b/g;
const LOCAL_NAME = /(['"])(?:datetime|datetimetz)(?:_immutable)?\1/g;
const ATTRIBUTE = /^\s*#\[/;
const COLUMN = /#\[\s*(?:\\?Doctrine\\ORM\\Mapping\\|ORM\\)Column\b(\((?:[^()]|\([^()]*\))*\))?/;
// A property, or a promoted constructor parameter, and its type.
const DECLARATION = /^\s*(?:(?:public|protected|private|readonly)\s+)+(\??[\\\w|]+)\s+\$(\w+)/;

export default async function check({ root }) {
  const errors = [];
  for (const path of phpFiles(root)) {
    const lines = readFileSync(join(root, path), 'utf8').split('\n');

    for (const [index, line] of lines.entries()) {
      const code = line.trim().startsWith('//') ? '' : line;
      for (const [type] of [...code.matchAll(LOCAL_CONSTANT), ...code.matchAll(LOCAL_NAME)]) {
        errors.push(
          `${path}:${index + 1}: ${type} does not store the date in UTC: use Types::DATETIME_UTC_IMMUTABLE (DATETIME_UTC_MUTABLE for a \\DateTime), ${RULE}.`,
        );
      }
    }

    for (const { attributes, type, name, line } of properties(lines)) {
      const column = COLUMN.exec(attributes);
      if (column && type.includes('DateTime') && !/\btype\s*:/.test(column[1] ?? '')) {
        errors.push(
          `${path}:${line}: the column of $${name} has no type, so Doctrine types it from ${type}, in local time: pass type: Types::DATETIME_UTC_IMMUTABLE (DATETIME_UTC_MUTABLE for a \\DateTime), ${RULE}.`,
        );
      }
    }
  }

  return errors;
}

// Each property with the attributes above it: the lines from an attribute's `#[` to the line that
// declares the property, blank lines and comments between them.
function* properties(lines) {
  let attributes = [];
  let depth = 0;
  for (const [index, line] of lines.entries()) {
    if (depth > 0 || ATTRIBUTE.test(line)) {
      attributes.push(line);
      depth += count(line, '[') - count(line, ']');
      continue;
    }
    const declaration = DECLARATION.exec(line);
    if (declaration) {
      const [, type, name] = declaration;
      yield { attributes: attributes.join('\n'), type, name, line: index + 1 };
    }
    const text = line.trim();
    if (text !== '' && !/^(?:\/\/|\/\*|\*)/.test(text)) {
      attributes = [];
    }
  }
}

function count(text, character) {
  return text.split(character).length - 1;
}

function phpFiles(root) {
  return execFileSync(
    'git',
    [
      'ls-files',
      '-z',
      '--cached',
      '--others',
      '--exclude-standard',
      '--',
      ':(glob)projects/*/api/src/**/*.php',
      ':(glob)libs/php/*/src/**/*.php',
    ],
    { cwd: root, encoding: 'utf8', maxBuffer: 1 << 26 },
  )
    .split('\0')
    .filter((path) => path && existsSync(join(root, path)))
    .sort();
}
