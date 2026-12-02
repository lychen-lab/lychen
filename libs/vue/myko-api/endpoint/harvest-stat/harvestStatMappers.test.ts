import { describe, expect, it } from 'vitest';
import { mapToModel } from './get-harvest-stats/mapToModel';

const strainUuid = '0190a1b2-0000-7000-8000-0000000000c3';
const otherStrainUuid = '0190a1b2-0000-7000-8000-0000000000c4';

function stat(key: string | null, label: string | null, totalGrams: number, harvestCount: number) {
  return {
    '@id': `/api/harvest_stats/${key}`,
    '@type': 'HarvestStat',
    key,
    label,
    totalGrams,
    harvestCount,
  };
}

describe('harvest stats response', () => {
  it('maps each group, in the order the API gives them', () => {
    const groups = mapToModel({
      member: [stat(strainUuid, 'M3782', 5400, 12), stat(otherStrainUuid, 'M3783', 850, 1)],
    });

    expect(groups).toEqual([
      { id: strainUuid, label: 'M3782', totalGrams: 5400, harvestCount: 12 },
      { id: otherStrainUuid, label: 'M3783', totalGrams: 850, harvestCount: 1 },
    ]);
  });

  it('keeps the group of the harvests with no strain or no wood, which has no key and no label', () => {
    const groups = mapToModel({ member: [stat(null, null, 300, 2)] });

    expect(groups).toEqual([{ totalGrams: 300, harvestCount: 2 }]);
  });

  it('is empty when nothing was harvested, and refuses a group without its totals', () => {
    expect(mapToModel({ member: [] })).toEqual([]);
    expect(() =>
      mapToModel({ member: [{ ...stat('a', 'a', 1, 1), totalGrams: undefined }] }),
    ).toThrow('harvest stat total');
    expect(() =>
      mapToModel({ member: [{ ...stat('a', 'a', 1, 1), harvestCount: undefined }] }),
    ).toThrow('harvest stat count');
  });
});
