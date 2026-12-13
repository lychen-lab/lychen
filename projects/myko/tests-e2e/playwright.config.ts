import { defineConfig, devices } from '@playwright/test';

// The app's dev server, started for the run on its own port, so that it never meets a
// `moon run myko-app:dev` left running on 5820.
const APP_URL = 'http://localhost:5821';

export default defineConfig({
  testDir: './tests',
  outputDir: './test-results',
  forbidOnly: !!process.env.CI,
  // The HTML report is what `moon run myko-tests-e2e:report` opens, and what QG uploads on failure.
  reporter: [['list'], ['html', { open: 'never', outputFolder: 'playwright-report' }]],
  use: {
    baseURL: APP_URL,
    locale: 'fr-FR',
    trace: 'retain-on-failure',
  },
  projects: [{ name: 'chromium', use: { ...devices['Pixel 7'] } }],
  webServer: {
    command: 'yarn workspace @lychen/myko-app dev --port 5821 --strictPort',
    url: APP_URL,
    reuseExistingServer: !process.env.CI,
    env: {
      // The fake login ("Never blocked", projects/myko/CLAUDE.md), in development only.
      VITE_MYKO_FAKE_AUTH: 'true',
      // The app calls its own origin: the tests answer `/api/` there (fakeApi.ts).
      VITE_MYKO_API_URL: APP_URL,
      // No mkcert certificate (definePwaViteConfig, libs/vite/pwa): plain HTTP.
      CI: 'true',
    },
  },
});
