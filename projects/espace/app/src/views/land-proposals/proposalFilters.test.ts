import { describe, expect, it } from 'vitest';
import {
  hasProposalFilters,
  parsePoint,
  readProposalFilters,
  toApiQuery,
  writeProposalFilters,
} from './proposalFilters';

describe('the filters on the proposals’ details, in the URL', () => {
  it('reads what the URL says', () => {
    expect(
      readProposalFilters({
        type: 'orchard',
        surface: '100',
        near: '45.7676,4.8343',
        radius: '25',
      }),
    ).toEqual({
      areaType: 'orchard',
      minSurface: 100,
      near: { latitude: 45.77, longitude: 4.83 },
      radius: 25,
    });
  });

  it('leaves out what it cannot read, as if absent', () => {
    expect(
      readProposalFilters({ type: 'moon', surface: '-3', near: '95,4', radius: '500' }),
    ).toEqual({ areaType: undefined, minSurface: undefined, near: undefined, radius: 10 });
    expect(readProposalFilters({})).toEqual({
      areaType: undefined,
      minSurface: undefined,
      near: undefined,
      radius: 10,
    });
  });

  it('writes the filters, keeps the URL’s others, and leaves the defaults out', () => {
    expect(
      writeProposalFilters(
        { city: 'Lyon', order: 'asc' },
        {
          areaType: 'garden',
          minSurface: 50,
          near: { latitude: 45.7676, longitude: 4.8343 },
          radius: 10,
        },
      ),
    ).toEqual({
      city: 'Lyon',
      order: 'asc',
      type: 'garden',
      surface: '50',
      near: '45.77,4.83',
      radius: undefined,
    });
  });

  it('drops the radius with the point', () => {
    expect(writeProposalFilters({ near: '45.77,4.83', radius: '50' }, { radius: 50 })).toEqual({
      type: undefined,
      surface: undefined,
      near: undefined,
      radius: undefined,
    });
  });

  it('reads back what it writes', () => {
    const filters = {
      areaType: 'cellar' as const,
      minSurface: 1000,
      near: { latitude: -21.11, longitude: 55.53 },
      radius: 50,
    };
    const query = writeProposalFilters({}, filters);
    const asUrl = Object.fromEntries(
      Object.entries(query).filter(
        (entry): entry is [string, string] => typeof entry[1] === 'string',
      ),
    );

    expect(readProposalFilters(asUrl)).toEqual(filters);
  });

  it('says whether a filter is set', () => {
    expect(hasProposalFilters({ radius: 50 })).toBe(false);
    expect(hasProposalFilters({ minSurface: 10, radius: 10 })).toBe(true);
  });
});

describe('the filters, as the API takes them', () => {
  it('gives the smallest surface as a comparison, and the radius with its point only', () => {
    expect(toApiQuery({ areaType: 'field', minSurface: 50, radius: 25 })).toEqual({
      areaType: 'field',
      'surfaceToShare[gte]': '50',
      near: undefined,
      radius: undefined,
    });
    expect(toApiQuery({ near: { latitude: 50.63, longitude: 3.06 }, radius: 25 })).toEqual({
      areaType: undefined,
      'surfaceToShare[gte]': undefined,
      near: '50.63,3.06',
      radius: 25,
    });
  });
});

describe('parsePoint', () => {
  it('takes a point within the earth’s bounds, to about a kilometre', () => {
    expect(parsePoint('48.8566,2.3522')).toEqual({ latitude: 48.86, longitude: 2.35 });
    expect(parsePoint('-90,180')).toEqual({ latitude: -90, longitude: 180 });
    expect(parsePoint('91,0')).toBeUndefined();
    expect(parsePoint('48.8;2.3')).toBeUndefined();
    expect(parsePoint('')).toBeUndefined();
  });
});
