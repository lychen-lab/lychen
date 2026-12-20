import { describe, expect, it } from 'vitest';
import { mapToModel } from './get-area-request-state-counts/mapToModel';

function response(counts: Record<string, number> | undefined, total: number | undefined) {
  return { '@id': '/api/.well-known/genid/1', '@type': 'Counts', counts, total };
}

describe('area request state counts response', () => {
  it('counts every state the front knows, 0 where no request stands', () => {
    expect(mapToModel(response({ draft: 2, active: 14 }, 16))).toEqual({
      byState: { draft: 2, pending_validation: 0, active: 14, archived: 0 },
      total: 16,
    });
  });

  it('keeps a state the front does not know yet in the total only', () => {
    expect(mapToModel(response({ active: 3, suspended: 1 }, 4)).byState.active).toBe(3);
    expect(mapToModel(response({ active: 3, suspended: 1 }, 4)).total).toBe(4);
  });

  it('refuses counts without their total', () => {
    expect(() => mapToModel(response({}, undefined))).toThrow('area request counts total');
  });
});
