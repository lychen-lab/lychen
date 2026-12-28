// @vitest-environment jsdom
import { afterEach, describe, expect, it } from 'vitest';

import { buildMushroomLogTimeline } from '@lychen/typescript-myko/timeline/mushroomLogTimeline';
import { mountComponent } from '@lychen/vue-business-myko-core/testing/dom';

import LogTimeline from './LogTimeline.vue';

const items = buildMushroomLogTimeline({
  inoculation: {
    uuid: 'inoculation-1',
    inoculatedAt: '2026-03-12',
    method: 'dowels',
    quantity: 40,
    notes: 'Souche M3782',
  },
  journalEntries: [
    {
      uuid: 'entry-1',
      occurredAt: new Date(2026, 3, 2, 18, 30).toISOString(),
      kind: 'state_change',
      text: 'prepared → incubating',
    },
    {
      uuid: 'entry-2',
      occurredAt: new Date(2026, 3, 20, 9, 0).toISOString(),
      kind: 'soaking',
    },
  ],
  harvests: [{ uuid: 'harvest-1', harvestedAt: '2026-05-09', weightGrams: 350 }],
});

let mounted: ReturnType<typeof mountComponent> | undefined;

afterEach(() => mounted?.unmount());

function renderLines(locale: string) {
  mounted = mountComponent(LogTimeline, { items }, locale);
  return [...mounted.element.querySelectorAll('li')];
}

function title(line?: Element) {
  return line?.querySelector('div > span')?.textContent?.trim();
}

function texts(line?: Element) {
  return [...(line?.querySelectorAll('p') ?? [])].map((text) => text.textContent?.trim());
}

describe('LogTimeline', () => {
  it('shows one line per item, in the order it is given', () => {
    const lines = renderLines('fr-FR');

    expect(lines.map(title)).toEqual([
      'Récolte de 350 g',
      'Trempage',
      'Changement d’état',
      'Inoculation',
    ]);
  });

  it('gives the method and the quantity of an inoculation, then its notes', () => {
    expect(texts(renderLines('fr-FR')[3])).toEqual(['Chevilles · Quantité : 40', 'Souche M3782']);
  });

  it('translates the states of a change of state', () => {
    expect(texts(renderLines('fr-FR')[2])).toEqual(['Préparée → En incubation']);
  });

  it('has no text for an entry without one', () => {
    expect(texts(renderLines('fr-FR')[1])).toEqual([]);
  });

  it('dates each line with its local day', () => {
    const days = renderLines('fr-FR').map((line) =>
      line.querySelector('time')?.getAttribute('datetime'),
    );

    expect(days).toEqual(['2026-05-09', '2026-04-20', '2026-04-02', '2026-03-12']);
  });

  it('speaks the current language', () => {
    const lines = renderLines('en-US');

    expect(title(lines[0])).toBe('Harvest of 350 g');
    expect(texts(lines[2])).toEqual(['Prepared → Incubating']);
  });
});
