import type { Meta, StoryObj } from '@storybook/vue3-vite';

import LandRequestCard from '@lychen/vue-business-espace-core/area-request/components/card/LandRequestCard.vue';

const meta = {
  title: 'Espace/Terrain (Land)/ Card - Demande',
  component: LandRequestCard,
  argTypes: {},
  args: {},
} satisfies Meta<typeof LandRequestCard>;

export default meta;
type Story = StoryObj<typeof meta>;

const request = {
  uuid: '019b705c-46db-7974-ad15-84b918ecbdcb',
  requesterFirstName: 'John',
  requesterLastName: 'Doe',
  minimalSurfaceRequested: 50,
  description:
    'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nullam nec metus vel ante finibus facilisis.',
  city: 'Lyon',
};

const DefaultData = {
  request,
  avatarUrl: 'https://images.pexels.com/photos/35417978/pexels-photo-35417978.png',
};
export const Default: Story = {
  args: {
    ...DefaultData,
  },
};

export const Approved: Story = {
  name: 'Utilisateur·rice vérifié·e',
  args: {
    ...DefaultData,
    isApproved: true,
  },
};
export const TooLongDescription: Story = {
  name: 'Description (trop) longue',
  args: {
    ...DefaultData,
    request: {
      ...request,
      description:
        'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nullam nec metus vel ante finibus facilisis. Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nullam nec metus vel ante finibus facilisis. Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nullam nec metus vel ante finibus facilisis.',
    },
  },
};
