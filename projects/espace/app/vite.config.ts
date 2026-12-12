import { definePwaViteConfig } from '@lychen/vite-pwa/definePwaViteConfig';

export default definePwaViteConfig({
  dirname: import.meta.dirname,
  port: 5810,
  host: 'app.espace.lychen.local',
  name: 'Espace',
  description: 'Espace application from Lychen ecosystem',
  iconsDir: 'logos/espace',
});
