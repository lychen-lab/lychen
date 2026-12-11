import type frFr from './fr-FR';

export default {
  title_label: 'Title',
  title_required: 'Give your space a title.',
  description_label: 'Description',
  description_required: 'Describe your space.',
  surface_total_label: 'Total surface (m²)',
  surface_total_required: 'Enter the total surface.',
  surface_to_share_label: 'Surface to share (m²)',
  surface_to_share_required: 'Enter the surface to share.',
  surface_invalid: 'A surface is a whole number of m², 1 or more.',
  city_label: 'City',
  city_required: 'Enter the city.',
  altitude_label: 'Altitude (m)',
  altitude_required: 'Enter the altitude.',
  altitude_invalid: 'The altitude is a whole number of metres.',
  too_long: 'Too long ({max} characters at most).',
  activities_label: 'Possible activities',
  activities_loading: 'Loading the activities…',
  submit_create: 'Create the draft',
  submit_edit: 'Save',
} satisfies typeof frFr;
