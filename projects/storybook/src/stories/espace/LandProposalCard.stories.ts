import type { Meta, StoryObj } from '@storybook/vue3-vite';

import LandProposalCard from '@lychen/vue-business-espace-core/area-proposal/components/card/LandProposalCard.vue';

const meta = {
  title: 'Espace/Terrain (Land)/ Card - Proposition',
  component: LandProposalCard,
  argTypes: {},
  args: {},
} satisfies Meta<typeof LandProposalCard>;

export default meta;
type Story = StoryObj<typeof meta>;

const proposal = {
  uuid: '019b6e7f-ab0b-736b-a4f9-c5f9335aeda3',
  title: 'Yupola Garden',
  description: 'Yupola Garden is a garden in the heart of the city.',
  surfaceToShare: 100,
  altitude: 456,
  city: 'Annecy',
};

const image =
  'https://images.pexels.com/photos/147640/pexels-photo-147640.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=1';

const DefaultData = {
  proposal,
  image,
  clickable: true,
  displayCity: true,
  displayFavoriteButton: true,
};

export const Default: Story = {
  args: DefaultData,
};

const LongDescriptionData = {
  proposal: {
    ...proposal,
    description:
      'Yupola Garden is a garden in the heart of the city. Yupola Garden is a garden in the heart of the city. Yupola Garden is a garden in the heart of the city. Yupola Garden is a garden in the heart of the city. Yupola Garden is a garden in the heart of the city. Yupola Garden is a garden in the heart of the city. Yupola Garden is a garden in the heart of the city. Yupola Garden is a garden in the heart of the city. Yupola Garden is a garden in the heart of the city. Yupola Garden is a garden in the heart of the city.',
  },
  image,
};

export const LongDescription: Story = {
  name: 'Avec une description (trop) longue',
  args: LongDescriptionData,
};

export const Favorite: Story = {
  name: 'Terrain mis en favori',
  args: { ...DefaultData, isFavorite: true, displayFavoriteButton: true },
};
