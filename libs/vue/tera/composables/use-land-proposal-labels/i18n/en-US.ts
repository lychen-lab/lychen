import type frFr from './fr-FR';

export default {
  property: {
    title: {
      label: 'Title',
      placeholder: 'Search co-gardeners',
    },
    preferred_interaction_mode: {
      label: 'Preferred interaction mode',
      placeholder: 'Select the preferred interaction mode',
      options: {
        together: 'Together',
        alone: 'Alone',
        no_preference: 'No preference',
        together_but_not_all_time: 'Together but not all the time',
      },
    },
    sharing_conditions: {
      label: 'Sharing conditions',
      placeholder: 'Select sharing conditions',
      options: {
        general_maintenance: 'General maintenance',
        gardening: 'Gardening',
        beehives: 'Beehives',
        vegetable_sharing: 'Vegetable sharing',
        fruit_sharing: 'Fruit sharing',
        flower_planting: 'Flower planting',
        tree_planting: 'Tree planting',
      },
    },
  },
  action: {},
} satisfies typeof frFr;
