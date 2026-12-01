import {
  buildMushroomLogTimeline,
  type MushroomLogTimelineItem,
} from '@lychen/typescript-front-model-business/mushroom/MushroomLogTimeline';
import { computed, toValue, type MaybeRefOrGetter } from 'vue';
import { useGetHarvests } from '../../endpoint/harvest/get-harvests';
import { useGetInoculation } from '../../endpoint/inoculation/get-inoculation';
import { useGetJournalEntries } from '../../endpoint/journal-entry/get-journal-entries';
import { useGetMushroomLog } from '../../endpoint/mushroom-log/get-mushroom-log';

/**
 * A log's timeline, the most recent first: its inoculation, journal entries and harvests merged
 * (`buildMushroomLogTimeline`), which the API has no endpoint for. `data` is undefined until all
 * of them are loaded, `isError` says when one of them could not be. It waits for an id, and
 * fetches again whenever it changes.
 */
export function useMushroomLogTimeline(id: MaybeRefOrGetter<string | undefined>) {
  const enabled = computed(() => Boolean(toValue(id)));
  // The whole of a log's journal and harvests, unpaginated: a log has a few dozen at most.
  function filters() {
    return { mushroomLog: toValue(id), pagination: false };
  }

  // The log says which inoculation it has, if any. No retries: an unknown log (404) is not worth
  // waiting for.
  const log = useGetMushroomLog(id, { retry: false });
  const inoculationId = computed(() => log.data.value?.inoculation?.id);
  const inoculation = useGetInoculation(inoculationId);
  const journalEntries = useGetJournalEntries(filters, { enabled });
  const harvests = useGetHarvests(filters, { enabled });

  const data = computed((): MushroomLogTimelineItem[] | undefined => {
    if (
      !log.data.value ||
      (inoculationId.value && !inoculation.data.value) ||
      !journalEntries.data.value ||
      !harvests.data.value
    ) {
      return undefined;
    }

    return buildMushroomLogTimeline({
      inoculation: inoculationId.value ? inoculation.data.value : undefined,
      journalEntries: journalEntries.data.value.member,
      harvests: harvests.data.value.member,
    });
  });

  const isError = computed(() =>
    [log, inoculation, journalEntries, harvests].some(
      (query) => query.isError.value && !query.data.value,
    ),
  );

  return { data, isError };
}
