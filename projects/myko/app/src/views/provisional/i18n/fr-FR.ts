import type { RouteName } from '@/router/routeNames';

const titles: Partial<Record<RouteName, string>> = {
  scan: 'Scanner',
  stats: 'Statistiques',
};

export default {
  titles,
  coming_soon: 'Cet écran arrive bientôt.',
};
