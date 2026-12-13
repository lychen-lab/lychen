// The services that exchange an event over lychen/event-bus share no code: each declares its own
// class for it, and their tests read the producer's example body,
// libs/events/<domain>/<type>.json (libs/events/README.md). An event without an example escapes
// those tests, and an example left behind by a rename or a removal tests nothing. This check
// fails on:
// - an event type with no example: one that a class of an API declares, the producer's class or a
//   consumer's copy (`#[AsMessage(serializedTypeName: '<type>')]` in projects/**/src), or that a
//   service subscribes to (projects/common/rabbitmq/subscriptions.conf);
// - a wildcard subscription (a `*` or `#` word) that matches no example;
// - a file of libs/events/<domain>/ other than its README.md and moon.yml that is not the example
//   of an event: named `<domain>.<aggregate>.<action>.v<n>.json`, a JSON object with no null in
//   it (an example carries the type of every field, see the README), and declared by a class of
//   the API publishing under <domain> (its `producer`, config/packages/lychen_event_bus.php). An
//   event its producer no longer declares while another API still reads it is reported with the
//   classes and subscriptions that read it: a producer publishes a version until no service reads
//   it (the event-bus README, Naming and versions);
// - a serialized type name or a binding key shaped neither `<domain>.<aggregate>.<action>.v<n>`
//   (the event-bus README's naming rule, which Outbox::record() enforces) nor
//   `<domain>.internal.…`;
// - a libs/events/…json path, in subscriptions.conf's comments, that does not exist.
// `<domain>.internal.…` names are the service's own background work, not events between APIs:
// they need no example. A background message keeps its class name as its type, or takes a
// serialized type name under that prefix: this check takes any other for an event's.
//
// It reads the attribute as the event-bus README writes it: at the start of a line (not in a
// comment), the type a string literal passed as `serializedTypeName:`. It reads the
// subscriptions as the broker's entrypoint.sh does: `<service> <binding key>`, one per line, a
// line whose first word starts with `#` being a comment.

import { execFileSync } from 'node:child_process';
import { existsSync, readFileSync } from 'node:fs';
import { join, posix } from 'node:path';

export const description =
  'Every event on the bus has its example body in libs/events, and every example is the body of an event';

const EXAMPLES = 'libs/events';
const SUBSCRIPTIONS = 'projects/common/rabbitmq/subscriptions.conf';
const PRODUCER_CONFIG = 'config/packages/lychen_event_bus.php';
const HOW = `${EXAMPLES}/README.md, Adding an event`;
const NAMING = 'lychen/event-bus README, Naming and versions';
const EVENT_TYPE = `\`<domain>.<aggregate>.<action>.v<n>\` (${NAMING})`;

// An event type, as Outbox::record() requires it: its first group is the producer's domain.
const TYPE = /^([a-z][a-z0-9_]*)\.[a-z][a-z0-9_]*\.[a-z][a-z0-9_]*\.v[1-9][0-9]*$/;
// `#[AsMessage(...)]` at the start of a line, its arguments up to the first `)`.
const ATTRIBUTE =
  /^[ \t]*#\[\s*(?:\\?Symfony\\Component\\Messenger\\Attribute\\)?AsMessage\s*\(([^)]*)\)/gm;
const NAMED = /\bserializedTypeName\s*:\s*(?:'([^'\\]*)'|"([^"\\$]*)")?/;
const STRING = /'([^'\\]*)'|"([^"\\$]*)"/g;
const PRODUCER = /['"]producer['"]\s*=>\s*['"]([^'"]*)['"]/;
// A path to an example, in a comment of subscriptions.conf (not `<domain>/<type>.json`).
const EXAMPLE_PATH = /libs\/events\/[a-z0-9_-]+\/[a-z0-9_.-]+\.json/g;

export default async function check({ root }) {
  const errors = [];
  const producers = readProducers(root, errors);
  const declarations = readDeclarations(root, errors);
  const subscriptions = readSubscriptions(root, errors);
  const examples = readExamples(root, errors);

  // Every type an API declares or a service subscribes to, with where.
  const references = new Map();
  function refer(type, where) {
    references.set(type, [...(references.get(type) ?? []), where]);
  }
  for (const { type, where } of declarations) {
    if (isInternal(type)) {
      continue;
    }
    if (TYPE.test(type)) {
      refer(type, `declared by ${where}`);
    } else {
      errors.push(
        `${where} declares ${type}, which is no event type, ${EVENT_TYPE}. If it is the service's own background work, not an event, set no serializedTypeName or name it under \`<domain>.internal.\`: this check takes any other serialized type name of an API for an event's.`,
      );
    }
  }
  for (const { service, key, where } of subscriptions) {
    if (isInternal(key)) {
      continue;
    }
    const words = key.split('.');
    if (words.includes('*') || words.includes('#')) {
      if (![...examples.keys()].some((type) => topicMatches(words, type.split('.')))) {
        errors.push(
          `${where} binds ${service} to ${key}, which matches no event with an example in ${EXAMPLES}: fix the binding key, or add the examples of the events it is meant for (${HOW}).`,
        );
      }
    } else if (TYPE.test(key)) {
      refer(key, `subscribed to by ${service} at ${where}`);
    } else {
      errors.push(
        `${where} binds ${service} to ${key}, which is no event type, ${EVENT_TYPE}: Outbox::record() publishes no event under it. The service gets its own work, \`<service>.internal.#\`, without a subscription.`,
      );
    }
  }

  for (const [type, where] of [...references].sort(([a], [b]) => a.localeCompare(b))) {
    if (!examples.has(type)) {
      errors.push(
        `${type} has no example body: add ${examplePath(type)} (${HOW}). It is ${where.join('; ')}.`,
      );
    }
  }

  for (const [type, path] of examples) {
    const domain = TYPE.exec(type)[1];
    const apis = [...producers].filter(([, producer]) => producer === domain).map(([api]) => api);
    if (apis.length === 0) {
      errors.push(
        `${path} is the example of no event: no API publishes under ${domain} (\`producer\` in its ${PRODUCER_CONFIG}). Delete it, or move it to the library of the domain that publishes it.`,
      );
    } else if (
      !declarations.some(({ type: declared, api }) => declared === type && apis.includes(api))
    ) {
      const undeclared = `no class of ${apis.join(', ')} declares #[AsMessage(serializedTypeName: '${type}')]`;
      // Still read elsewhere: the example is right, its producer stopped publishing too early.
      errors.push(
        references.has(type)
          ? `${path}: ${undeclared} any more, yet it is still ${references.get(type).join('; ')}. A producer publishes an event, alongside any new version, until no service reads it (${NAMING}): keep the producer's class until those services have moved on, then delete their classes and subscriptions, and this example.`
          : `${path} is the example of no event: ${undeclared}, and no service subscribes to it. Delete it, or, if its producer renamed the event, rename it after the new type: no service reads the old one.`,
      );
    }
  }

  return errors;
}

// API root → the domain it publishes under, from its lychen/event-bus config.
function readProducers(root, errors) {
  const producers = new Map();
  for (const path of files(root, [`:(glob)projects/**/${PRODUCER_CONFIG}`])) {
    const producer = readFileSync(join(root, path), 'utf8').match(PRODUCER)?.[1];
    if (producer) {
      producers.set(path.slice(0, -PRODUCER_CONFIG.length - 1), producer);
    } else {
      errors.push(
        `${path}: no \`'producer' => '<domain>'\`, which this check reads to know the events the API publishes.`,
      );
    }
  }

  return producers;
}

// Every serialized type name an API's class declares: { type, where, api }.
function readDeclarations(root, errors) {
  const declarations = [];
  for (const path of files(root, [':(glob)projects/**/src/**/*.php'])) {
    const source = readFileSync(join(root, path), 'utf8');
    if (!source.includes('AsMessage')) {
      continue;
    }
    const api = path.slice(0, path.indexOf('/src/'));
    for (const match of source.matchAll(ATTRIBUTE)) {
      const where = `${path}:${source.slice(0, match.index).split('\n').length}`;
      const named = match[1].match(NAMED);
      if (named) {
        const type = named[1] ?? named[2];
        if (type === undefined) {
          errors.push(
            `${where}: its serializedTypeName is not a string literal, which this check reads: write the type itself, '<domain>.<aggregate>.<action>.v<n>'.`,
          );
        } else {
          declarations.push({ type, where, api });
        }
      } else if (
        [...match[1].matchAll(STRING)].some(([, single, double]) => TYPE.test(single ?? double))
      ) {
        errors.push(
          `${where}: pass the event's type as a named argument, serializedTypeName: '<type>', which this check reads.`,
        );
      }
    }
  }

  return declarations;
}

// Every subscription of subscriptions.conf: { service, key, where }.
function readSubscriptions(root, errors) {
  const path = join(root, SUBSCRIPTIONS);
  if (!existsSync(path)) {
    errors.push(`${SUBSCRIPTIONS} is missing: update this check's SUBSCRIPTIONS if it moved.`);
    return [];
  }

  const subscriptions = [];
  readFileSync(path, 'utf8')
    .split('\n')
    .forEach((line, index) => {
      const where = `${SUBSCRIPTIONS}:${index + 1}`;
      const words = line.trim().split(/\s+/).filter(Boolean);
      if (words.length === 0) {
        return;
      }
      if (words[0].startsWith('#')) {
        for (const [example] of line.matchAll(EXAMPLE_PATH)) {
          if (!existsSync(join(root, example))) {
            errors.push(`${where} names ${example}, which does not exist: fix the path.`);
          }
        }
      } else if (words.length < 2) {
        errors.push(
          `${where}: \`${line.trim()}\` has no binding key: \`<service> <binding key>\`.`,
        );
      } else {
        subscriptions.push({ service: words[0], key: words[1], where });
      }
    });

  return subscriptions;
}

// Every example: type → its path. Reports the files of libs/events that are not one.
function readExamples(root, errors) {
  const examples = new Map();
  for (const path of files(root, [EXAMPLES])) {
    const parts = posix.relative(EXAMPLES, path).split('/');
    if (parts.length === 1) {
      if (parts[0] !== 'README.md') {
        errors.push(
          `${path}: an example belongs in its producer's library, ${EXAMPLES}/<domain>/.`,
        );
      }
      continue;
    }
    const [domain, file] = parts;
    if (parts.length > 2) {
      errors.push(
        `${path}: an example sits directly in its producer's library, ${EXAMPLES}/${domain}/.`,
      );
      continue;
    }
    if (file === 'README.md' || file === 'moon.yml') {
      continue;
    }

    const type = file.endsWith('.json') ? file.slice(0, -'.json'.length) : '';
    const match = TYPE.exec(type);
    if (!match || isInternal(type)) {
      errors.push(
        `${path} is no example: name it after the event's type, ${EXAMPLES}/${domain}/${domain}.<aggregate>.<action>.v<n>.json.`,
      );
      continue;
    }
    if (match[1] !== domain) {
      errors.push(
        `${path}: the example of ${type} belongs in ${examplePath(type)}, its producer's library.`,
      );
      continue;
    }

    let body;
    try {
      body = JSON.parse(readFileSync(join(root, path), 'utf8'));
    } catch (error) {
      errors.push(`${path} is not valid JSON: ${error.message}`);
      continue;
    }
    if (body === null || typeof body !== 'object' || Array.isArray(body)) {
      errors.push(`${path} must be a JSON object, the event's body.`);
      continue;
    }
    const nullField = findNull(body);
    if (nullField !== undefined) {
      errors.push(
        `${path} gives ${nullField} as null: give it a value, which carries its type, and list it as "may be null" in ${EXAMPLES}/${domain}/README.md.`,
      );
    }
    examples.set(type, path);
  }

  return examples;
}

function isInternal(name) {
  return name.split('.')[1] === 'internal';
}

function examplePath(type) {
  return `${EXAMPLES}/${TYPE.exec(type)[1]}/${type}.json`;
}

// The dotted path of a null value in a JSON body, or undefined if it has none.
function findNull(value, path = '') {
  if (value === null) {
    return path;
  }
  if (typeof value === 'object') {
    for (const [key, item] of Object.entries(value)) {
      const found = findNull(item, path ? `${path}.${key}` : key);
      if (found !== undefined) {
        return found;
      }
    }
  }

  return undefined;
}

// Whether a topic exchange routes the routing key to the binding key, both split into words:
// `*` matches one word, `#` zero or more.
function topicMatches(binding, key) {
  if (binding.length === 0) {
    return key.length === 0;
  }
  const [word, ...rest] = binding;
  if (word === '#') {
    return key.some((_, index) => topicMatches(rest, key.slice(index))) || topicMatches(rest, []);
  }

  return key.length > 0 && (word === '*' || word === key[0]) && topicMatches(rest, key.slice(1));
}

// The files git tracks or would add (not those it ignores) under the pathspecs, relative to the
// root, sorted.
function files(root, pathspecs) {
  const output = execFileSync(
    'git',
    ['ls-files', '-z', '--cached', '--others', '--exclude-standard', '--', ...pathspecs],
    { cwd: root, encoding: 'utf8', maxBuffer: 1 << 26 },
  );

  return [...new Set(output.split('\0'))]
    .filter((path) => path && existsSync(join(root, path)))
    .sort();
}
