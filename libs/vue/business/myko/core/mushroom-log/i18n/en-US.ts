import type { InoculationMethod } from '../../inoculation/immutable/inoculationMethod';
import type { JournalEntryKind } from '../../journal-entry/immutable/journalEntryKind';
import type { MushroomLogState } from '../immutable/mushroomLogState';
import type frFr from './fr-FR';

// Typed on the model's constants: a state, kind or method without its translation is a type error.
const state: Record<MushroomLogState, string> = {
  prepared: 'Prepared',
  incubating: 'Incubating',
  fruiting: 'Fruiting',
  retired: 'Retired',
};

const journalEntryKind: Record<JournalEntryKind, string> = {
  note: 'Note',
  observation: 'Observation',
  soaking: 'Soaking',
  watering: 'Watering',
  moving: 'Moving',
  treatment: 'Treatment',
  other: 'Other',
  state_change: 'State change',
};

const inoculationMethod: Record<InoculationMethod, string> = {
  dowels: 'Dowels',
  sawdust: 'Sawdust',
  other: 'Other',
};

export default {
  state,
  journal_entry_kind: journalEntryKind,
  inoculation_method: inoculationMethod,
} satisfies typeof frFr;
