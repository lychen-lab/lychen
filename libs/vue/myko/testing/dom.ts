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

/** A gesture on an element that is not there is a failing test, not a gesture that does nothing. */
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

export async function setValue(element: Element | null | undefined, value: string) {
  const input = found(element, 'The field to fill') as HTMLInputElement;
  input.value = value;
  input.dispatchEvent(new Event('input', { bubbles: true }));
  await flushPromises();
}

/** Submits a form as a person does: with its button. */
export async function submitForm(root: ParentNode) {
  await click(root.querySelector('button[type=submit]'));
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
  const input = found(fieldByLabel(root, label), `The field ${label}`);
  await setValue(input, value);
  input.dispatchEvent(new FocusEvent('blur'));
  await flushPromises();
}

/** Opens the select of the field with this label, and picks an option by its text. */
export async function chooseOption(root: ParentNode, label: string, option: string) {
  // jsdom has no layout: Reka's select measures and scrolls its list.
  globalThis.ResizeObserver ??= class {
    observe() {}
    unobserve() {}
    disconnect() {}
  };
  Element.prototype.scrollIntoView ??= () => {};

  found(fieldByLabel(root, label), `The select ${label}`).dispatchEvent(
    new KeyboardEvent('keydown', { key: 'Enter', bubbles: true }),
  );
  await flushPromises();
  const options = [...document.body.querySelectorAll('[role=option]')];
  await click(options.find((element) => element.textContent?.trim() === option));
}
