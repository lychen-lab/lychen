import { createSSRApp, defineComponent } from 'vue';
import { renderToString } from 'vue/server-renderer';
import { createI18n } from 'vue-i18n';
import { describe, expect, it } from 'vitest';

import { useSpeciesLabels, type UseSpeciesLabels } from './useSpeciesLabels';

// `useI18n` needs a component's setup: render a bare one, in Node, with the app's i18n options.
async function labelsFor(locale: string): Promise<UseSpeciesLabels> {
  let labels: UseSpeciesLabels | undefined;
  const app = createSSRApp(
    defineComponent({
      setup() {
        labels = useSpeciesLabels();
        return () => null;
      },
    }),
  );
  app.use(createI18n({ legacy: false, locale, fallbackLocale: 'en-US' }));
  await renderToString(app);

  if (!labels) {
    throw new Error('useSpeciesLabels was not called');
  }

  return labels;
}

describe('useSpeciesLabels', () => {
  it('falls back to the scientific name, then to the code, for a code with no translation', async () => {
    const { fungusSpeciesLabel, woodSpeciesLabel } = await labelsFor('fr-FR');

    expect(fungusSpeciesLabel({ code: 'morel', scientificName: 'Morchella esculenta' })).toBe(
      'Morchella esculenta',
    );
    expect(woodSpeciesLabel({ code: 'walnut', scientificName: 'Juglans' })).toBe('Juglans');
    expect(fungusSpeciesLabel({ code: 'morel' })).toBe('morel');
  });
});
