import type { RouteName } from '@/router/routeNames';

const titles: Partial<Record<RouteName, string>> = {
  log_detail: 'Fiche bûche',
  labels: 'Étiquettes',
  scan: 'Scanner',
  stats: 'Statistiques',
};

export default {
  titles,
  coming_soon: 'Cet écran arrive bientôt.',
};
