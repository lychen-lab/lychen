# Storybook

The component workshop of the Vue libraries (`libs/vue/components-*`): each component rendered
on its own, side by side in the light and dark themes, with its controls, its generated
documentation (autodocs) and an accessibility check (`@storybook/addon-a11y`). It runs locally
only and is not deployed (`docs/deployment.md`, "Not deployed").

```bash
moon run storybook:dev     # The workshop, on port 6006
moon run storybook:build   # A static build, in storybook-static/
```

Stories live in `src/stories/`, one folder per library (`business/` for
`vue-components-business`), as `<Component>.stories.ts`. `.storybook/main.ts` only looks under
`src/`: a story next to its component in `libs/` is not picked up.
`.storybook/preview.ts` sets up what every story gets: vue-i18n, the light/dark decorator and the
`css-core` surface backgrounds.
