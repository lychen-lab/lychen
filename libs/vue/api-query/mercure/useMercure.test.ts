import { describe, expect, it } from 'vitest';
import { updatedUuid } from './useMercure';

describe('updatedUuid', () => {
  it('gives the uuid of the resource changed or deleted', () => {
    const uuid = '0198c7a2-5b1e-7c3d-9f00-1a2b3c4d5e6f';
    expect(updatedUuid({ '@id': `/api/area_proposals/${uuid}`, uuid })).toBe(uuid);
    expect(updatedUuid({ '@id': `/api/area_proposals/${uuid}` })).toBe(uuid);
  });
});
