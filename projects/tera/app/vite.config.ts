import { definePwaViteConfig } from '@lychen/vite-pwa/definePwaViteConfig';

export default definePwaViteConfig({
  dirname: import.meta.dirname,
  port: 5800,
  host: 'app.tera.lychen.local',
  name: 'Tera',
  description: 'Tera application from Lychen ecosystem',
  iconsDir: 'logos/tera',
  devTools: true,
});
