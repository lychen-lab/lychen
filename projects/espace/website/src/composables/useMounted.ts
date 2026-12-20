import { onMounted, ref, type Ref } from 'vue';

/**
 * False while the page is prerendered and hydrated, true once it is mounted in the browser. A
 * query that waits for it fetches in the browser only: the prerendered page and the hydrated one
 * then render the same, without the API.
 */
export function useMounted(): Readonly<Ref<boolean>> {
  const mounted = ref(false);
  onMounted(() => {
    mounted.value = true;
  });
  return mounted;
}
