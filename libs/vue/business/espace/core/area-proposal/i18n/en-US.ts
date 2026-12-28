import type { AreaType } from '../immutable/areaType';
import type { Compensation } from '../immutable/compensation';
import type { SoilType } from '../immutable/soilType';
import type { SunExposure } from '../immutable/sunExposure';
import type frFr from './fr-FR';

// Typed on the constants: a code without its translation is a type error.
const area_type: Record<AreaType, string> = {
  garden: 'Garden',
  field: 'Field',
  orchard: 'Orchard',
  cellar: 'Cellar',
  greenhouse: 'Greenhouse',
  rooftop: 'Rooftop',
  other: 'Other',
};

const sun_exposure: Record<SunExposure, string> = {
  full_sun: 'Full sun',
  partial_shade: 'Partial shade',
  shade: 'Shade',
};

const soil_type: Record<SoilType, string> = {
  clay: 'Clay',
  sandy: 'Sandy',
  loamy: 'Loamy',
  chalky: 'Chalky',
  stony: 'Stony',
  humus: 'Humus-rich',
};

const compensation: Record<Compensation, string> = {
  free: 'Free',
  harvest_sharing: 'Harvest sharing',
  maintenance: 'Upkeep of the place',
};

export default { area_type, sun_exposure, soil_type, compensation } satisfies typeof frFr;
