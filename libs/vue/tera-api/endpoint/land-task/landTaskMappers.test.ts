import { LAND_TASK_STATE } from '@lychen/typescript-front-model-business/land/LandTask';
import { describe, expect, it } from 'vitest';
import { mapToModel as mapCreated } from './create-land-task/mapToModel';
import { mapToRequest as toCreateRequest } from './create-land-task/mapToRequest';
import { mapToModel as mapOne } from './get-land-task/mapToModel';
import { mapToModel as mapPage } from './get-land-tasks/mapToModel';
import { mapToModel as mapUpdated } from './update-land-task/mapToModel';
import { mapToRequest as toUpdateRequest } from './update-land-task/mapToRequest';

const uuid = '0190a1b2-0000-7000-8000-000000000001';
const land = '0190a1b2-0000-7000-8000-0000000000aa';
const item = {
  '@id': `/api/land_tasks/${uuid}`,
  '@type': 'LandTask',
  uuid,
  title: 'Pailler les fraisiers',
  startDate: null,
  dueDate: '2026-03-20T00:00:00+00:00',
  state: 'to_be_done' as const,
  land,
  landArea: null,
  createdAt: '2026-03-12T08:30:00+00:00',
  updatedAt: '2026-03-13T09:00:00+00:00',
};
const landTask = {
  id: uuid,
  title: 'Pailler les fraisiers',
  startDate: undefined,
  dueDate: new Date('2026-03-20T00:00:00+00:00'),
  state: LAND_TASK_STATE.ToBeDone,
  landId: land,
  landAreaId: undefined,
  createdAt: new Date('2026-03-12T08:30:00+00:00'),
  updatedAt: new Date('2026-03-13T09:00:00+00:00'),
};

describe('land task responses', () => {
  it.each([
    ['read', mapOne],
    ['created', mapCreated],
    ['changed', mapUpdated],
  ])('a %s task is the front task, identified by its uuid, with no null', (_, mapToModel) => {
    expect(mapToModel(item)).toStrictEqual(landTask);
  });

  it('maps each task of a page and keeps its total', () => {
    const page = mapPage({ totalItems: 12, member: [item] });

    expect(page.totalItems).toBe(12);
    expect(page.member).toStrictEqual([landTask]);
  });

  it('refuses a task the API gave without its uuid', () => {
    expect(() => mapOne({ ...item, uuid: null })).toThrow('land task uuid');
  });
});

describe('land task requests', () => {
  it('sends the land with what a creation gives', () => {
    expect(toCreateRequest({ landId: land, title: 'Arroser' })).toStrictEqual({
      body: { land, title: 'Arroser' },
    });
  });

  it('sends only what an edit changes', () => {
    expect(
      toUpdateRequest({ id: uuid, input: { dueDate: new Date('2026-03-21T00:00:00Z') } }),
    ).toStrictEqual({ path: { uuid }, body: { dueDate: '2026-03-21T00:00:00.000Z' } });
  });
});
