import { createApp, h, type Component } from 'vue';
import { configDefault } from '@lychen/vue-i18n/configs/ConfigDefault';
import { createI18n } from '@lychen/vue-i18n/configs/createI18n';

/**
 * Helpers of the component tests, which run in jsdom (`// @vitest-environment jsdom`): the
 * component is mounted in the page with the apps' i18n, and a person's gestures are DOM events.
 */

/** Mounts a component with the apps' i18n. Its listeners are props: `{ onSubmit }`. */
export function mountComponent(
  component: Component,
  props: Record<string, unknown> = {},
  locale = 'fr-FR',
) {
  const element = document.createElement('div');
  document.body.append(element);
  const app = createApp(() => h(component, props));
  app.use(createI18n({ ...configDefault(), locale }));
  app.mount(element);

  return {
    element,
    unmount() {
      app.unmount();
      element.remove();
    },
  };
}

/** Lets the pending promises and the next render happen. */
export function flushPromises(): Promise<void> {
  return new Promise((resolve) => setTimeout(resolve));
}

function found<T extends Element>(element: T | null | undefined, what: string): T {
  if (!element) {
    throw new Error(`${what} not found`);
  }
  return element;
}

export async function click(element: Element | null | undefined) {
  found(element, 'The element to click').dispatchEvent(new MouseEvent('click', { bubbles: true }));
  await flushPromises();
}

/** Types a value in a field, then leaves it. */
export async function fill(element: Element | null | undefined, value: string) {
  const input = found(element, 'The field to fill') as HTMLInputElement;
  input.value = value;
  input.dispatchEvent(new Event('input', { bubbles: true }));
  input.dispatchEvent(new FocusEvent('blur'));
  await flushPromises();
}

/** Submits a form as a person does: with its button. */
export async function submitForm(root: ParentNode) {
  await click(root.querySelector('button[type=submit]'));
}

/** The input of the field with this label, found as a person does. */
export function fieldByLabel(root: ParentNode, label: string) {
  const labelElement = [...root.querySelectorAll('label')].find(
    (element) => element.textContent?.trim() === label,
  );
  return document.getElementById(labelElement?.htmlFor ?? '');
}

/** The messages the form shows under its fields. */
export function fieldMessages(root: ParentNode): string[] {
  return [...root.querySelectorAll('[id$=-form-item-message]')].map(
    (element) => element.textContent?.trim() ?? '',
  );
}
