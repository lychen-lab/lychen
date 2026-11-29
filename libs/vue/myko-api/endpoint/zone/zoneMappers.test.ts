import { describe, expect, it } from 'vitest';
import { mapToModel as mapCreated } from './create-zone/mapToModel';
import { mapToRequest as toCreateRequest } from './create-zone/mapToRequest';
import { mapToModel as mapOne } from './get-zone/mapToModel';
import { mapToModel as mapPage } from './get-zones/mapToModel';
import { mapToModel as mapUpdated } from './update-zone/mapToModel';
import { mapToRequest as toUpdateRequest } from './update-zone/mapToRequest';

const uuid = '0190a1b2-0000-7000-8000-000000000001';
const item = {
  '@id': `/api/zones/${uuid}`,
  '@type': 'Zone',
  uuid,
  name: 'Sous-bois',
  description: null,
  createdAt: '2026-03-12T08:30:00+00:00',
  updatedAt: '2026-03-13T09:00:00+00:00',
};
const zone = {
  id: uuid,
  name: 'Sous-bois',
  createdAt: new Date('2026-03-12T08:30:00+00:00'),
  updatedAt: new Date('2026-03-13T09:00:00+00:00'),
};

describe('zone responses', () => {
  it.each([
    ['read', mapOne],
    ['created', mapCreated],
    ['changed', mapUpdated],
  ])('a %s zone is the front zone, identified by its uuid, with no null', (_, mapToModel) => {
    expect(mapToModel(item)).toStrictEqual({ ...zone, description: undefined });
  });

  it('keeps the description a zone has', () => {
    expect(mapOne({ ...item, description: 'Sous les chênes' }).description).toBe('Sous les chênes');
  });

  it('maps each zone of a page and keeps its total', () => {
    const page = mapPage({ totalItems: 12, member: [item] });

    expect(page.totalItems).toBe(12);
    expect(page.member).toStrictEqual([{ ...zone, description: undefined }]);
  });

  it('refuses a zone the API gave without its uuid', () => {
    expect(() => mapOne({ ...item, uuid: null })).toThrow('zone uuid');
  });
});

describe('zone requests', () => {
  it('leaves a blank description out of a creation', () => {
    expect(toCreateRequest({ name: 'Cave', description: undefined })).toStrictEqual({
      body: { name: 'Cave' },
    });
  });

  it('sends a description on a creation', () => {
    expect(toCreateRequest({ name: 'Cave', description: 'Fraîche' }).body).toStrictEqual({
      name: 'Cave',
      description: 'Fraîche',
    });
  });

  it('clears a blank description on an edit', () => {
    expect(toUpdateRequest({ id: uuid, input: { name: 'Cave' } })).toStrictEqual({
      path: { uuid },
      body: { name: 'Cave', description: null },
    });
  });
});
