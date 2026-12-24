import vue from '@vitejs/plugin-vue';
import { defineConfig } from 'vitest/config';

// Only for the tests of the components: the lib is not built on its own.
export default defineConfig({ plugins: [vue()] });
