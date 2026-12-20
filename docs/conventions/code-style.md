# Code conventions

The style of the code is set in the configuration of TypeScript (`tsconfig.options.json`), ESLint
(`eslint.config.js`) and Prettier (`prettier.config.js`), and the `typecheck`, `lint` and `format`
tasks of the frontend stack's projects check it ([tasks](tasks.md)). One rule that they do not
check:

- **Props/emits**: `defineProps<T>()` and `defineEmits<E>()` with full TypeScript types
