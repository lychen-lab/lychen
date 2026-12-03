import { describe, expect, it } from 'vitest';
import { mapToModel } from './get-area-proposal-state-counts/mapToModel';

function response(counts: Record<string, number> | undefined, total: number | undefined) {
  return { '@id': '/api/.well-known/genid/1', '@type': 'Counts', counts, total };
}

describe('area proposal state counts response', () => {
  it('counts every state the front knows, 0 where no proposal stands', () => {
    expect(mapToModel(response({ draft: 2, published: 14 }, 16))).toEqual({
      byState: { draft: 2, verification: 0, published: 14, archived: 0 },
      total: 16,
    });
  });

  it('keeps a state the front does not know yet in the total only', () => {
    expect(mapToModel(response({ published: 3, suspended: 1 }, 4))).toEqual({
      byState: { draft: 0, verification: 0, published: 3, archived: 0 },
      total: 4,
    });
  });

  it('gives 0 everywhere when nothing matches, and refuses counts without their total', () => {
    expect(mapToModel(response(undefined, 0)).byState).toEqual({
      draft: 0,
      verification: 0,
      published: 0,
      archived: 0,
    });
    expect(() => mapToModel(response({}, undefined))).toThrow('area proposal counts total');
  });
});
