import { createApp, h, type Component } from 'vue';

import { configDefault } from '@lychen/vue-i18n/configs/ConfigDefault';
import { createI18n } from '@lychen/vue-i18n/configs/createI18n';

/**
 * Helpers of the component tests, which run in jsdom (`// @vitest-environment jsdom`): the
 * component is mounted in the page, so that what it shows in a portal (a sheet) is found with the
 * rest, and a person's gestures are plain DOM events.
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

export async function click(element: Element | undefined) {
  (element as HTMLElement | undefined)?.click();
  await flushPromises();
}

export async function setValue(element: Element | null, value: string) {
  (element as HTMLInputElement).value = value;
  element?.dispatchEvent(new Event('input', { bubbles: true }));
  await flushPromises();
}

export async function submitForm(root: ParentNode) {
  root.querySelector('form')?.dispatchEvent(new Event('submit', { cancelable: true }));
  await flushPromises();
}

export function buttonByText(root: ParentNode, text: string) {
  return [...root.querySelectorAll('button')].find((button) => button.textContent?.trim() === text);
}

/** The input of the field with this label, found as a person does. */
export function fieldByLabel(root: ParentNode, label: string) {
  const labelElement = [...root.querySelectorAll('label')].find(
    (element) => element.textContent?.trim() === label,
  );
  return document.getElementById(labelElement?.htmlFor ?? '');
}

/** Entering a number is typing it and leaving the field. */
export async function enterNumber(root: ParentNode, label: string, value: string) {
  const input = fieldByLabel(root, label);
  await setValue(input, value);
  input?.dispatchEvent(new FocusEvent('blur'));
  await flushPromises();
}
