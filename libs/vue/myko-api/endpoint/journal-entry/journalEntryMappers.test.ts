import { describe, expect, it } from 'vitest';
import { mapToModel as mapCreated } from './create-journal-entry/mapToModel';
import { mapToRequest as toCreateRequest } from './create-journal-entry/mapToRequest';
import { mapToModel as mapPage } from './get-journal-entries/mapToModel';

const uuid = '0190a1b2-0000-7000-8000-0000000000a1';
const logUuid = '0190a1b2-0000-7000-8000-0000000000b2';
const item = {
  '@id': `/api/journal_entries/${uuid}`,
  '@type': 'JournalEntry',
  uuid,
  mushroomLog: logUuid,
  occurredAt: '2026-05-02T09:30:00+02:00',
  kind: 'soaking',
  text: null,
  createdAt: '2026-05-02T09:31:00+02:00',
  updatedAt: '2026-05-02T09:31:00+02:00',
};

describe('journal entry responses', () => {
  it('maps each entry of a page to the front entry, its log given by id, and keeps its total', () => {
    const page = mapPage({ totalItems: 12, member: [item] });

    expect(page.totalItems).toBe(12);
    expect(page.member).toStrictEqual([
      {
        id: uuid,
        mushroomLog: { id: logUuid },
        // A moment, with its offset: the same instant in any time zone.
        occurredAt: new Date('2026-05-02T07:30:00Z'),
        kind: 'soaking',
        text: undefined,
        createdAt: new Date('2026-05-02T07:31:00Z'),
      },
    ]);
  });

  it('refuses an entry without its date, and ignores a kind it does not know', () => {
    expect(() => mapPage({ member: [{ ...item, occurredAt: null }] })).toThrow(
      'journal entry date',
    );
    expect(mapPage({ member: [{ ...item, kind: 'pruning' }] }).member[0]?.kind).toBeUndefined();
  });
});

describe('created journal entry', () => {
  it('is the front entry, its log given by id', () => {
    expect(mapCreated(item)).toStrictEqual({
      id: uuid,
      mushroomLog: { id: logUuid },
      occurredAt: new Date('2026-05-02T07:30:00Z'),
      kind: 'soaking',
      text: undefined,
      createdAt: new Date('2026-05-02T07:31:00Z'),
    });
    expect(() => mapCreated({ ...item, occurredAt: null })).toThrow('journal entry date');
  });

  it('is sent with its log, and without the moment or the text when they are blank', () => {
    expect(toCreateRequest({ mushroomLogId: logUuid, input: { kind: 'soaking' } })).toStrictEqual({
      body: { mushroomLog: logUuid, kind: 'soaking' },
    });
  });

  it('sends the moment as the same instant, whatever the time zone', () => {
    expect(
      toCreateRequest({
        mushroomLogId: logUuid,
        input: {
          kind: 'note',
          text: 'Mycélium visible',
          occurredAt: new Date('2026-05-02T07:30:00Z'),
        },
      }).body,
    ).toStrictEqual({
      mushroomLog: logUuid,
      kind: 'note',
      text: 'Mycélium visible',
      occurredAt: '2026-05-02T07:30:00.000Z',
    });
  });
});
