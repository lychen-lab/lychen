// @vitest-environment jsdom
import { afterEach, beforeEach, describe, expect, it, vi } from 'vitest';
import { button, deferred, fakeApi, json, mountView, problem, settle } from '@/testing/mountView';
import View from './View.vue';

vi.hoisted(() => vi.stubEnv('VITE_ESPACE_API_URL', 'https://api.test'));

const UUID = '0195d0b4-6e4f-7a1c-9d2e-3f4a5b6c7d8e';
const MATCH_PATH = `/api/area_matches/${UUID}`;
const READ = `PATCH ${MATCH_PATH}/read`;
const SEND = `POST ${MATCH_PATH}/messages`;
const MESSAGES = 'GET /api/area_match_messages';

const MATCH = {
  uuid: UUID,
  place: 'accepted',
  myRole: 'requester',
  proposalId: '0195d0b4-6e4f-7a1c-9d2e-000000000009',
  proposalTitle: 'Potager',
  ownerFirstName: 'Camille',
  introduction: 'Bonjour, je cherche un potager.',
  unreadMessages: 0,
};

function message(id: number, content: string, more: Record<string, unknown> = {}) {
  return {
    uuid: `0195d0b4-6e4f-7a1c-9d2e-00000000000${id}`,
    content,
    mine: false,
    readAt: null,
    createdAt: '2026-12-28T10:00:00+00:00',
    ...more,
  };
}

/** The newest first, as the API gives them. */
function page(...member: unknown[]) {
  return { member, totalItems: member.length };
}

let mounted: Awaited<ReturnType<typeof mountView>> | undefined;
let visibility: DocumentVisibilityState = 'visible';

async function open(answers: Record<string, unknown> = {}) {
  const api = fakeApi({
    [`GET ${MATCH_PATH}`]: MATCH,
    [MESSAGES]: page(),
    [READ]: MATCH,
    ...answers,
  });
  vi.stubGlobal('fetch', api.fetch);
  mounted = await mountView(View, { name: 'chat', path: '/chats/:uuid' }, `/chats/${UUID}`, [
    'chats',
    'land-proposal',
  ]);
  await settle();
  return { ...api, element: mounted.element, queryClient: mounted.queryClient };
}

function box(element: HTMLElement) {
  return element.querySelector('textarea')!;
}

async function type(element: HTMLElement, text: string) {
  box(element).value = text;
  box(element).dispatchEvent(new Event('input', { bubbles: true }));
  await settle();
}

function pressCtrlEnter(element: HTMLElement, more: KeyboardEventInit = {}) {
  box(element).dispatchEvent(
    new KeyboardEvent('keydown', { key: 'Enter', ctrlKey: true, bubbles: true, ...more }),
  );
}

function show(state: DocumentVisibilityState) {
  visibility = state;
  document.dispatchEvent(new Event('visibilitychange'));
}

beforeEach(() => {
  visibility = 'visible';
  vi.spyOn(document, 'visibilityState', 'get').mockImplementation(() => visibility);
  Element.prototype.scrollIntoView = vi.fn();
});

afterEach(() => mounted?.unmount());

describe('writing', () => {
  it('sends a message once, however many times the shortcut is pressed', async () => {
    const answer = deferred<Response>();
    const { element, requests } = await open({ [SEND]: () => answer.promise });
    await type(element, 'Bonjour');

    pressCtrlEnter(element);
    pressCtrlEnter(element, { repeat: true });
    await settle();
    pressCtrlEnter(element);
    await settle();
    answer.resolve(json(message(1, 'Bonjour', { mine: true }), 201));
    await settle();

    expect(requests.filter((request) => request === SEND)).toHaveLength(1);
    expect(box(element).value).toBe('');
    expect(element.querySelector('[role=alert]')).toBeNull();
  });

  it('keeps what is typed while a message goes', async () => {
    const answer = deferred<Response>();
    const { element } = await open({ [SEND]: () => answer.promise });
    await type(element, 'Bonjour');
    pressCtrlEnter(element);
    await settle();
    expect(box(element).value).toBe('');

    await type(element, 'Et aussi');
    answer.resolve(json(message(1, 'Bonjour', { mine: true }), 201));
    await settle();

    expect(box(element).value).toBe('Et aussi');
  });

  it('gives back a message that did not go, before what was typed since', async () => {
    const answers = [deferred<Response>(), deferred<Response>()];
    let sent = 0;
    const { element, requests } = await open({ [SEND]: () => answers[sent++]!.promise });
    await type(element, 'Bonjour');
    pressCtrlEnter(element);
    await settle();
    answers[0]!.resolve(problem(500));
    await settle();
    expect(box(element).value).toBe('Bonjour');
    expect(element.querySelector('[role=alert]')).not.toBeNull();

    pressCtrlEnter(element);
    await settle();
    await type(element, 'Et aussi');
    answers[1]!.resolve(problem(500));
    await settle();

    expect(requests.filter((request) => request === SEND)).toHaveLength(2);
    expect(box(element).value).toBe('Bonjour\nEt aussi');
  });
});

describe('reading', () => {
  it('says that the messages did not load, and marks none as read', async () => {
    const { element, answers, requests } = await open({
      [`GET ${MATCH_PATH}`]: { ...MATCH, unreadMessages: 1 },
      [MESSAGES]: () => problem(500),
    });
    expect(element.querySelector('[data-introduction]')).toBeNull();
    expect(requests).not.toContain(READ);

    answers[MESSAGES] = page(message(1, 'Venez samedi'));
    button(element, 'Réessayer')!.click();
    await settle();

    expect(element.textContent).toContain('Venez samedi');
    expect(requests.filter((request) => request === READ)).toHaveLength(1);
  });

  it('keeps the conversation and the draft when a refetch fails', async () => {
    const { element, answers, queryClient } = await open({
      [MESSAGES]: page(message(1, 'Venez samedi', { readAt: '2026-12-28T10:01:00+00:00' })),
    });
    await type(element, 'Un long message');

    answers[`GET ${MATCH_PATH}`] = () => problem(403);
    answers[MESSAGES] = () => problem(403);
    await queryClient.invalidateQueries();
    await settle();

    expect(element.textContent).toContain('Venez samedi');
    expect(box(element).value).toBe('Un long message');
  });

  it('marks as read a message that comes while the previous one is being marked', async () => {
    const first = deferred<Response>();
    const { element, answers, requests, queryClient } = await open({
      [MESSAGES]: page(message(1, 'Bonjour')),
      [READ]: () => first.promise,
    });
    answers[MESSAGES] = page(message(2, 'Venez samedi'), message(1, 'Bonjour'));
    await queryClient.invalidateQueries();
    await settle();
    expect(element.textContent).toContain('Venez samedi');
    expect(requests.filter((request) => request === READ)).toHaveLength(1);

    first.resolve(json(MATCH));
    await settle();

    expect(requests.filter((request) => request === READ)).toHaveLength(2);
  });

  it('waits for the page to be looked at', async () => {
    visibility = 'hidden';
    const { requests } = await open({ [MESSAGES]: page(message(1, 'Bonjour')) });
    expect(requests).not.toContain(READ);

    show('visible');
    await settle();

    expect(requests.filter((request) => request === READ)).toHaveLength(1);
  });

  it('does not insist when marking fails', async () => {
    const { requests } = await open({
      [MESSAGES]: page(message(1, 'Bonjour')),
      [READ]: () => problem(500),
    });

    expect(requests.filter((request) => request === READ)).toHaveLength(1);
  });
});
