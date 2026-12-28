---
paths:
  - '**/*.{ts,vue,js,mjs,cjs,yml}'
---

# Code conventions

`lint` and `format` check the style of the frontend stack's projects: Prettier
(`prettier.config.js`), ESLint (`eslint.config.js`), strict TypeScript (`tsconfig.options.json`).
What surprises in them, all errors:

- A named function is a declaration, never `const f = () => …` (`func-style`)
- No `console.*` at all, not only `console.log`
- A Vue component is `<template>`, then `<script>`, then `<style>`, in a PascalCase file; a folder
  under `components/` is kebab-case
- YAML: `.yml`, single quotes, keys in alphabetical order. A `moon.yml` starts with `dependsOn`,
  itself sorted. Nothing checks the files outside the frontend projects (`.moon/`, workflows, APIs):
  they follow the extension and the quotes, not always the order

Not checked, and followed everywhere: `defineProps<T>()` and `defineEmits<E>()` with full TypeScript
types.
