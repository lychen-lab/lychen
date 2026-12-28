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

// The API front-lib boundary (docs/conventions/api-front-libs.md): an API's SDK and its client
// belong to its front lib, libs/vue/business/<domain>/api; everything else imports an endpoint composable from
// its folder. Each front lib's package.json `exports` makes Vite, vue-tsc and Vitest refuse any
// other path into it, but eslint-plugin-import ignores `exports`, so ESLint names them here.
const SDK_MESSAGE =
  "Only libs/vue/business/<domain>/api uses an API's SDK: import an endpoint composable from it (docs/conventions/api-front-libs.md).";
const CLIENT_MESSAGE =
  "An API's client is its front lib's own: import an endpoint composable from @lychen/vue-business-<domain>-api/endpoints/<resource>/<endpoint>.";
const API_BOUNDARY = {
  patterns: [
    {
      group: ['@lychen/typescript-*-api-sdk', '@lychen/typescript-*-api-sdk/**'],
      message: SDK_MESSAGE,
    },
    {
      group: ['@lychen/vue-business-*-api/client', '@lychen/vue-business-*-api/client/**'],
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
    selector: String.raw`ImportExpression[source.value=/^@lychen\u002Fvue-business-[a-z0-9-]+-api\u002Fclient(\u002F|$)/]`,
    message: CLIENT_MESSAGE,
  },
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
      // Its fixer, which the pre-commit hook runs, takes the brackets off any unitless number
      // without checking the result: leading-[1.04] and scale-[1.04] become leading-1.04 and
      // scale-1.04, for which Tailwind generates no CSS, and opacity-[0.5] becomes opacity-0.5,
      // 0.5%. It has no option, and 4.4.1-beta.1 still does it:
      // https://github.com/francoismassart/eslint-plugin-tailwindcss/issues/469
      // enforces-canonical-classname, on Tailwind's own canonicalisation, keeps the rewrites that
      // give the same CSS (z-[123] to z-123, aspect-[16/9] to aspect-video). Pixel sizes on the
      // spacing scale (w-[60px] to w-15) are no longer suggested: they change the unit to rem.
      'tailwindcss/no-unnecessary-arbitrary-value': 'off',
      'no-restricted-imports': ['error', API_BOUNDARY],
      'no-restricted-syntax': ['error', ...API_BOUNDARY_DYNAMIC],
    },
  },
  {
    // The boundary itself: each API's front lib and SDK, and createApiClient's tests, which run
    // it against a generated client.
    files: [
      'libs/vue/business/*/api/**',
      'libs/typescript/*-api-sdk/**',
      'libs/typescript/api-client/**/*.test.ts',
    ],
    rules: {
      'no-restricted-imports': 'off',
      'no-restricted-syntax': 'off',
    },
  },
]);
