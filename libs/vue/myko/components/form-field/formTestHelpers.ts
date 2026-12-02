import type { VueWrapper } from '@vue/test-utils';

/** The input of the field with this label, found as a person does. */
export function fieldByLabel(wrapper: VueWrapper, label: string) {
  const labelElement = wrapper.findAll('label').find((element) => element.text() === label);
  return wrapper.get(`#${labelElement?.attributes('for')}`);
}

/** Entering a number is typing it and leaving the field. */
export async function enterNumber(wrapper: VueWrapper, label: string, value: string) {
  const input = fieldByLabel(wrapper, label);
  await input.setValue(value);
  await input.trigger('blur');
}
