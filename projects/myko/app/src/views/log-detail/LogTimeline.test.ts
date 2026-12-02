// @vitest-environment jsdom
import { mount } from '@vue/test-utils';
import { describe, expect, it } from 'vitest';

import { buildMushroomLogTimeline } from '@lychen/typescript-front-model-business/mushroom/MushroomLogTimeline';
import { configDefault } from '@lychen/vue-i18n/configs/ConfigDefault';
import { createI18n } from '@lychen/vue-i18n/configs/createI18n';

import LogTimeline from './LogTimeline.vue';

// Months are 0-based in Date: new Date(2026, 2, 12) is 12 March 2026, in local time.
const items = buildMushroomLogTimeline({
  inoculation: {
    id: 'inoculation-1',
    inoculatedAt: new Date(2026, 2, 12),
    method: 'dowels',
    quantity: 40,
    notes: 'Souche M3782',
  },
  journalEntries: [
    {
      id: 'entry-1',
      occurredAt: new Date(2026, 3, 2, 18, 30),
      kind: 'state_change',
      text: 'prepared → incubating',
    },
    {
      id: 'entry-2',
      occurredAt: new Date(2026, 3, 20, 9, 0),
      kind: 'soaking',
    },
  ],
  harvests: [{ id: 'harvest-1', harvestedAt: new Date(2026, 4, 9), weightGrams: 350 }],
});

function renderTimeline(locale: string) {
  return mount(LogTimeline, {
    props: { items },
    global: { plugins: [createI18n({ ...configDefault(), locale })] },
  });
}

describe('LogTimeline', () => {
  it('shows one line per item, in the order it is given', () => {
    const lines = renderTimeline('fr-FR').findAll('li');

    expect(lines).toHaveLength(4);
    expect(lines.map((line) => line.find('span.font-medium').text())).toEqual([
      'Récolte de 350 g',
      'Trempage',
      'Changement d’état',
      'Inoculation',
    ]);
  });

  it('gives the method and the quantity of an inoculation, then its notes', () => {
    const inoculation = renderTimeline('fr-FR').findAll('li')[3];

    expect(inoculation?.findAll('p').map((text) => text.text())).toEqual([
      'Chevilles · Quantité : 40',
      'Souche M3782',
    ]);
  });

  it('translates the states of a change of state', () => {
    const stateChange = renderTimeline('fr-FR').findAll('li')[2];

    expect(stateChange?.find('p').text()).toBe('Préparée → En incubation');
  });

  it('has no text for an entry without one', () => {
    expect(renderTimeline('fr-FR').findAll('li')[1]?.findAll('p')).toHaveLength(0);
  });

  it('dates each line with its local day', () => {
    const days = renderTimeline('fr-FR')
      .findAll('time')
      .map((time) => time.attributes('datetime'));

    expect(days).toEqual(['2026-05-09', '2026-04-20', '2026-04-02', '2026-03-12']);
  });

  it('speaks the current language', () => {
    const lines = renderTimeline('en-US').findAll('li');

    expect(lines[0]?.find('span.font-medium').text()).toBe('Harvest of 350 g');
    expect(lines[2]?.find('p').text()).toBe('Prepared → Incubating');
  });
});
