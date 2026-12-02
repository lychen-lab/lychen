import { describe, expect, it } from 'vitest';

import { countByState } from './countByState';

describe('countByState', () => {
  it('counts the logs of each state, and gives 0 for a state with none', () => {
    expect(
      countByState([
        { state: 'fruiting' },
        { state: 'incubating' },
        { state: 'fruiting' },
        { state: 'retired' },
      ]),
    ).toEqual({ prepared: 0, incubating: 1, fruiting: 2, retired: 1 });
  });

  it('gives only zeros for no log, and skips a state the front does not know', () => {
    const zeros = { prepared: 0, incubating: 0, fruiting: 0, retired: 0 };

    expect(countByState([])).toEqual(zeros);
    expect(countByState([{ state: undefined }])).toEqual(zeros);
  });
});
