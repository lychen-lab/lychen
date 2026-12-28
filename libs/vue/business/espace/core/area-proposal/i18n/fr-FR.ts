import type { AreaType } from '../immutable/areaType';
import type { Compensation } from '../immutable/compensation';
import type { SoilType } from '../immutable/soilType';
import type { SunExposure } from '../immutable/sunExposure';

// Typed on the constants: a code without its translation is a type error.
const area_type: Record<AreaType, string> = {
  garden: 'Jardin',
  field: 'Champ',
  orchard: 'Verger',
  cellar: 'Cave',
  greenhouse: 'Serre',
  rooftop: 'Toit',
  other: 'Autre',
};

const sun_exposure: Record<SunExposure, string> = {
  full_sun: 'Plein soleil',
  partial_shade: 'Mi-ombre',
  shade: 'Ombre',
};

const soil_type: Record<SoilType, string> = {
  clay: 'Argileux',
  sandy: 'Sableux',
  loamy: 'Limoneux',
  chalky: 'Calcaire',
  stony: 'Caillouteux',
  humus: 'Humifère',
};

const compensation: Record<Compensation, string> = {
  free: 'Gratuit',
  harvest_sharing: 'Partage de la récolte',
  maintenance: 'Entretien du lieu',
};

export default { area_type, sun_exposure, soil_type, compensation };
