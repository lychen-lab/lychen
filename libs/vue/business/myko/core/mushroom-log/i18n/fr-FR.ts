import type { InoculationMethod } from '../../inoculation/immutable/inoculationMethod';
import type { JournalEntryKind } from '../../journal-entry/immutable/journalEntryKind';
import type { MushroomLogState } from '../immutable/mushroomLogState';

// Typed on the model's constants: a state, kind or method without its translation is a type error.
const state: Record<MushroomLogState, string> = {
  prepared: 'Préparée',
  incubating: 'En incubation',
  fruiting: 'En production',
  retired: 'Retirée',
};

const journalEntryKind: Record<JournalEntryKind, string> = {
  note: 'Note',
  observation: 'Observation',
  soaking: 'Trempage',
  watering: 'Arrosage',
  moving: 'Déplacement',
  treatment: 'Traitement',
  other: 'Autre',
  state_change: 'Changement d’état',
};

const inoculationMethod: Record<InoculationMethod, string> = {
  dowels: 'Chevilles',
  sawdust: 'Sciure',
  other: 'Autre',
};

export default {
  state,
  journal_entry_kind: journalEntryKind,
  inoculation_method: inoculationMethod,
};
