// @vitest-environment jsdom
import { afterEach, describe, expect, it } from 'vitest';
import { mountComponent } from '../../../testing/dom';
import LandProposalRules from '../rules/LandProposalRules.vue';
import LandProposalCharacteristics from './LandProposalCharacteristics.vue';

let mounted: ReturnType<typeof mountComponent> | undefined;

afterEach(() => mounted?.unmount());

function render(proposal: Record<string, unknown>) {
  mounted = mountComponent(LandProposalCharacteristics, { proposal });
  return mounted.element;
}

function facts(root: ParentNode): Record<string, string> {
  return Object.fromEntries(
    [...root.querySelectorAll('[data-fact]')].map((fact) => [
      fact.querySelector('dt')?.textContent?.trim(),
      fact.querySelector('dd')?.textContent?.trim(),
    ]),
  );
}

describe('LandProposalCharacteristics', () => {
  it('names what the proposal says, its codes in words', () => {
    const element = render({
      areaType: 'orchard',
      sunExposure: 'partial_shade',
      soilType: 'loamy',
      compensation: 'harvest_sharing',
      availableFrom: '2027-03-01',
      availableUntil: '2027-10-31',
    });

    expect(facts(element)).toEqual({
      'Type d’espace': 'Verger',
      Ensoleillement: 'Mi-ombre',
      Sol: 'Limoneux',
      Contrepartie: 'Partage de la récolte',
      Disponibilité: 'Du 01 mars 2027 au 31 oct. 2027',
    });
  });

  it('says what is offered and what is not, and nothing of what it does not say', () => {
    const element = render({ waterAccess: true, toolsAvailable: false });

    const amenities = [...element.querySelectorAll('[data-amenity]')].map((amenity) => [
      amenity.getAttribute('data-amenity'),
      amenity.getAttribute('data-offered'),
      amenity.textContent?.trim(),
    ]);
    expect(amenities).toEqual([
      ['water_access', 'true', 'Accès à l’eau'],
      ['tools_available', 'false', '– Pas d’outils sur place'],
    ]);
    expect(element.querySelectorAll('[data-fact]')).toHaveLength(0);
  });

  it('gives an open period from its one end', () => {
    expect(facts(render({ availableFrom: '2027-03-01' }))).toEqual({
      Disponibilité: 'À partir du 01 mars 2027',
    });
  });

  it('shows nothing when the proposal says none of it, nor a code this front does not know', () => {
    const element = render({ areaType: 'treehouse', waterAccess: null });

    expect(element.querySelector('section')).toBeNull();
  });
});

describe('LandProposalRules', () => {
  it('lists the rules, and nothing without any', () => {
    mounted = mountComponent(LandProposalRules, { rules: ['Pas de feu.', 'Refermer le portail.'] });
    expect([...mounted.element.querySelectorAll('li')].map((li) => li.textContent?.trim())).toEqual(
      ['Pas de feu.', 'Refermer le portail.'],
    );
    mounted.unmount();

    mounted = mountComponent(LandProposalRules, { rules: [] });
    expect(mounted.element.querySelector('section')).toBeNull();
  });
});
