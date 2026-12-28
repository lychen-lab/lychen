import type frFr from './fr-FR';

export default {
  title: 'Characteristics',
  area_type: 'Kind of space',
  sun_exposure: 'Sun',
  soil_type: 'Soil',
  compensation: 'In return',
  availability: 'Availability',
  available_between: 'From {from} to {until}',
  available_from: 'From {from}',
  available_until: 'Until {until}',
  amenities: 'Amenities',
  water_access: { yes: 'Water access', no: 'No water access' },
  tools_available: { yes: 'Tools on site', no: 'No tools on site' },
  storage_available: { yes: 'Storage available', no: 'No storage' },
  accessible_for_reduced_mobility: {
    yes: 'Accessible to people with reduced mobility',
    no: 'Not accessible to people with reduced mobility',
  },
} satisfies typeof frFr;
