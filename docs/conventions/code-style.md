---
paths:
  - '**/*.{ts,vue,js,mjs,cjs,yml}'
---

# Code conventions

- **TypeScript strict mode** everywhere; ESLint flat config with Vue + TS rules
- **No `console.log`** in production code (ESLint error)
- **YAML files** must use `.yml` extension (enforced)
- **Prettier**: 100-char line width, single quotes, trailing commas
- **Vue SFC order**: `<template>` → `<script>` → `<style>`
- **Props/emits**: `defineProps<T>()` and `defineEmits<E>()` with full TypeScript types
