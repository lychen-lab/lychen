import globals from 'globals';
import pluginJs from '@eslint/js';
import tseslint from 'typescript-eslint';
import pluginVue from 'eslint-plugin-vue';
import eslintConfigPrettier from 'eslint-config-prettier';
import importPlugin from 'eslint-plugin-import';
import eslintPluginUnicorn from 'eslint-plugin-unicorn';
import markdown from '@eslint/markdown';
import checkFile from 'eslint-plugin-check-file';
import eslintPluginYml from 'eslint-plugin-yml';
import { defineConfig } from 'eslint/config';
import tailwind from 'eslint-plugin-tailwindcss';
import path from 'node:path';

// The API front-lib boundary (CLAUDE.md, API front libs): an API's SDK and its client belong to
// its front lib, libs/vue/<api>-api; everything else imports an endpoint composable from its
// folder. Each front lib's package.json `exports` makes Vite, vue-tsc and Vitest refuse any other
// path into it, but eslint-plugin-import ignores `exports`, so ESLint names them here.
const SDK_MESSAGE =
  "Only libs/vue/<api>-api uses an API's SDK: import an endpoint composable from it (CLAUDE.md, API front libs).";
const CLIENT_MESSAGE =
  "An API's client is its front lib's own: import an endpoint composable from @lychen/vue-<api>-api/endpoint/<resource>/<endpoint>.";
const API_BOUNDARY = {
  patterns: [
    {
      group: ['@lychen/typescript-*-api-sdk', '@lychen/typescript-*-api-sdk/**'],
      message: SDK_MESSAGE,
    },
    {
      group: ['@lychen/vue-*-api/client', '@lychen/vue-*-api/client/**'],
      message: CLIENT_MESSAGE,
    },
  ],
};
// no-restricted-imports skips dynamic imports: the same specifiers in an `import()`, for
// no-restricted-syntax. An esquery regex cannot hold a `/`, hence `\u002F`.
const API_BOUNDARY_DYNAMIC = [
  {
    selector: String.raw`ImportExpression[source.value=/^@lychen\u002Ftypescript-[a-z0-9-]+-api-sdk(\u002F|$)/]`,
    message: SDK_MESSAGE,
  },
  {
    selector: String.raw`ImportExpression[source.value=/^@lychen\u002Fvue-[a-z0-9-]+-api\u002Fclient(\u002F|$)/]`,
    message: CLIENT_MESSAGE,
  },
];

// The exceptions: tera's components and pages that still call its SDK and client directly. They
// move to endpoint composables one resource at a time (libs/vue/tera-api/client/useTeraApi.ts).
// This list only shrinks: never add a file, and remove one once it imports neither. The
// api-boundary-legacy workspace check (tools/workspace-checks) fails on both, and on tera-api's
// ./client/useTeraApi export once no file here imports it: it goes with the last entry, as does
// the block below that turns the rules off for these files.
const API_BOUNDARY_LEGACY = [
  'libs/vue/tera/components/land-area/card/CardTeraLandArea.vue',
  'libs/vue/tera/components/land-greenhouse/card/CardTeraLandGreenhouse.vue',
  'libs/vue/tera/components/land-member-invitation/badge/BadgeTeraLandMemberInvitation.vue',
  'libs/vue/tera/components/land-member-invitation/card/CardTeraLandMemberInvitation.vue',
  'libs/vue/tera/components/land-member-invitation/dialogs/create/DialogTeraLandMemberInvitationCreate.vue',
  'libs/vue/tera/components/land-member-invitation/dialogs/delete/DialogTeraLandMemberInvitationDelete.vue',
  'libs/vue/tera/components/land-member-invitation/dialogs/update/DialogTeraLandMemberInvitationUpdate.vue',
  'libs/vue/tera/components/land-member-invitation/forms/FormTeraLandMemberInvitationCreate.vue',
  'libs/vue/tera/components/land-member-invitation/forms/FormTeraLandMemberInvitationUpdate.vue',
  'libs/vue/tera/components/land-member/card/CardTeraLandMember.vue',
  'libs/vue/tera/components/land-member/dialogs/delete/DialogTeraLandMemberDelete.vue',
  'libs/vue/tera/components/land-member/dialogs/update/DialogTeraLandMemberUpdate.vue',
  'libs/vue/tera/components/land-member/form/FormTeraLandMemberUpdate.vue',
  'libs/vue/tera/components/land-proposal/dialogs/manage/DialogTeraLandProposalManage.vue',
  'libs/vue/tera/components/land-proposal/grid/GridTeraLandProposal.vue',
  'libs/vue/tera/components/land-role/badge/BadgeTeraLandRole.vue',
  'libs/vue/tera/components/land-role/card/CardTeraLandRole.vue',
  'libs/vue/tera/components/land-role/dialogs/create/DialogTeraLandRoleCreate.vue',
  'libs/vue/tera/components/land-role/dialogs/delete/DialogTeraLandRoleDelete.vue',
  'libs/vue/tera/components/land-role/dialogs/update/DialogTeraLandRoleUpdate.vue',
  'libs/vue/tera/components/land-role/forms/FormTeraLandRoleCreate.vue',
  'libs/vue/tera/components/land-role/forms/FormTeraLandRoleUpdate.vue',
  'libs/vue/tera/components/land-role/forms/fields/FormFieldTeraLandRole.vue',
  'libs/vue/tera/components/land-role/forms/fields/index.ts',
  'libs/vue/tera/components/land-task/badges/state/BadgeTeraLandTaskState.vue',
  'libs/vue/tera/components/land-task/badges/state/i18n/en-US.ts',
  'libs/vue/tera/components/land-task/badges/state/i18n/fr-FR.ts',
  'libs/vue/tera/components/land-task/card/CardTeraLandTask.vue',
  'libs/vue/tera/components/land-task/data-table/DataTableTeraLandTask.vue',
  'libs/vue/tera/components/land-task/dialogs/create/DialogTeraLandTaskCreate.vue',
  'libs/vue/tera/components/land-task/dialogs/delete/DialogTeraLandTaskDelete.vue',
  'libs/vue/tera/components/land-task/dialogs/update/DialogTeraLandTaskUpdate.vue',
  'libs/vue/tera/components/land-task/dialogs/update/index.ts',
  'libs/vue/tera/components/land-task/dropdown-menu/DropdownMenuTeraLandTaskMain.vue',
  'libs/vue/tera/components/land-task/forms/FormTeraLandTaskCreate.vue',
  'libs/vue/tera/components/land-task/forms/FormTeraLandTaskUpdate.vue',
  'libs/vue/tera/components/land/dialogs/delete/DialogTeraLandDelete.vue',
  'libs/vue/tera/components/land/forms/FormTeraLandCreate.vue',
  'libs/vue/tera/components/land/forms/FormTeraLandUpdate.vue',
  'libs/vue/tera/components/permission/form/field/FormFieldTeraPermissions.vue',
  'libs/vue/tera/composables/use-land-guard/useLandGuard.ts',
  'libs/vue/tera/events/LandEvents.ts',
  'libs/vue/tera/events/LandMemberEvents.ts',
  'libs/vue/tera/events/LandMemberInvitationEvents.ts',
  'libs/vue/tera/events/LandRoleEvents.ts',
  'libs/vue/tera/events/LandTaskEvents.ts',
  'projects/tera/app/src/components/banners/BannerTeraShareYourLand.vue',
  'projects/tera/app/src/layouts/land-layout/LandLayout.vue',
  'projects/tera/app/src/layouts/land-layout/index.ts',
  'projects/tera/app/src/layouts/main/TheLayout.vue',
  'projects/tera/app/src/pages/co-gardening/dashboard/PageCoGardening.vue',
  'projects/tera/app/src/pages/co-gardening/proposals/PageCoGardeningProposals.vue',
  'projects/tera/app/src/pages/co-gardening/requests/PageCoGardeningRequests.vue',
  'projects/tera/app/src/pages/land/dashboard/PageLandDashboard.vue',
  'projects/tera/app/src/pages/land/settings/PageLandSettingsTeam.vue',
  'projects/tera/app/src/pages/land/tasks/PageLandTasks.vue',
  'projects/tera/app/src/pages/lands/PageLands.vue',
];

export default defineConfig([
  {
    ignores: [
      '*.min.js',
      '*.map',
      '*.snap',
      '**/build/**',
      '**/dist/**',
      // vite-ssg's scratch directory, which a build creates and deletes while a lint may walk it.
      '**/.vite-ssg-temp/**',
      '**/.nuxt/**',
      '**/cache/**',
      // The workflows, not the scripts they run (the github-scripts project).
      '.github/*',
      '!.github/scripts/',
      '**/*.mts',
      '**/generated/**',
      '**/tests-examples/**',
      '**/playwright-report/**',
      '**/test-results/**',
      '**/storybook-static/**',
    ],
  },
  {
    plugins: {
      unicorn: eslintPluginUnicorn,
      'check-file': checkFile,
    },
  },
  { languageOptions: { globals: globals.node } },
  pluginJs.configs.recommended,
  ...tseslint.configs.recommended,
  ...pluginVue.configs['flat/recommended'],
  eslintConfigPrettier,
  importPlugin.flatConfigs.recommended,
  ...markdown.configs.processor,
  ...eslintPluginYml.configs['flat/recommended'],
  tailwind.configs['recommended'],
  {
    settings: {
      tailwindcss: {
        // Absolute, so every project lints against the shared design system. A relative path
        // (or the plugin's `src/style.css` default) resolves per project and crashes the projects
        // that have no stylesheet.
        cssConfigPath: path.resolve(import.meta.dirname, 'libs/css/core/all.css'),
      },
    },
  },
  {
    files: ['**/*.vue'],
    languageOptions: {
      parserOptions: { parser: tseslint.parser },
      globals: { ...globals.browser },
    },
    rules: {
      'vue/block-order': [
        'error',
        {
          order: ['template', 'script', 'style'],
        },
      ],
    },
  },
  {
    files: ['**/compose.*.yml', '**/compose.yml'],
    rules: {
      'yml/no-empty-mapping-value': ['off'],
    },
  },
  {
    rules: {
      'no-console': 'error',
      'no-debugger': process.env.NODE_ENV === 'production' ? 'error' : 'off',
      'import/no-default-export': 'off',
      'import/first': 'off',
      'import/newline-after-import': 'error',
      'import/no-duplicates': 'error',
      'import/no-unresolved': 'off', //Need eslint-import-resolver-typescript, waiting for flatconfig and error fix on package side
      'func-style': ['error', 'declaration'],
      'vue/multi-word-component-names': 'off',
      '@typescript-eslint/no-empty-object-type': [
        'error',
        { allowInterfaces: 'with-single-extends' },
      ],
      '@typescript-eslint/no-unused-vars': 'off',
      'check-file/filename-naming-convention': [
        'error',
        {
          '**/*.vue': 'PASCAL_CASE',
          //"**/!(*.config).{js,ts}": "PASCAL_CASE",
        },
      ],
      'check-file/folder-naming-convention': [
        'error',
        {
          'components/**/': 'KEBAB_CASE',
        },
      ],
      'yml/sort-keys': ['error'],
      'yml/file-extension': ['error', { extension: 'yml' }],
      'yml/block-sequence': 'error',
      'yml/no-multiple-empty-lines': ['error', { max: 1 }],
      'yml/quotes': ['error', { prefer: 'single', avoidEscape: true }],
      'yml/sort-sequence-values': ['error', { order: { type: 'asc' }, pathPattern: '^dependsOn$' }],
      'yml/no-empty-sequence-entry': ['error'],
      'tailwindcss/no-custom-classname': 'off',
      'no-restricted-imports': ['error', API_BOUNDARY],
      'no-restricted-syntax': ['error', ...API_BOUNDARY_DYNAMIC],
    },
  },
  {
    // The boundary itself: each API's front lib and SDK, and createApiClient's tests, which run
    // it against a generated client.
    files: [
      'libs/vue/*-api/**',
      'libs/typescript/*-api-sdk/**',
      'libs/typescript/api-client/**/*.test.ts',
    ],
    rules: {
      'no-restricted-imports': 'off',
      'no-restricted-syntax': 'off',
    },
  },
  // ESLint rejects an empty `files`: no block once the list is empty.
  ...(API_BOUNDARY_LEGACY.length > 0
    ? [
        {
          files: API_BOUNDARY_LEGACY,
          rules: {
            'no-restricted-imports': 'off',
            'no-restricted-syntax': 'off',
          },
        },
      ]
    : []),
]);
