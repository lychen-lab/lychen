import {
  buildMushroomLogTimeline,
  type MushroomLogTimelineItem,
} from '@lychen/typescript-myko/timeline/mushroomLogTimeline';
import { computed, toValue, type MaybeRefOrGetter } from 'vue';
import { useGetHarvests } from '../../endpoints/harvest/get-harvests';
import { useGetInoculation } from '../../endpoints/inoculation/get-inoculation';
import { useGetJournalEntries } from '../../endpoints/journal-entry/get-journal-entries';
import { useGetMushroomLog } from '../../endpoints/mushroom-log/get-mushroom-log';

/**
 * A log's timeline, the most recent first: its inoculation, journal entries and harvests merged
 * (`buildMushroomLogTimeline`), which the API has no endpoint for. `data` is undefined until all
 * of them are loaded, `isError` says when one of them could not be. It waits for a uuid, and
 * fetches again whenever it changes.
 */
export function useMushroomLogTimeline(uuid: MaybeRefOrGetter<string | undefined>) {
  const enabled = computed(() => Boolean(toValue(uuid)));
  // The whole of a log's journal and harvests, unpaginated: a log has a few dozen at most.
  function filters() {
    return { mushroomLog: toValue(uuid), pagination: false };
  }

  // The log says which inoculation it has, if any. No retries: an unknown log (404) is not worth
  // waiting for.
  const log = useGetMushroomLog(uuid, { retry: false });
  const inoculationUuid = computed(() => log.data.value?.inoculation);
  const inoculation = useGetInoculation(inoculationUuid);
  const journalEntries = useGetJournalEntries(filters, { enabled });
  const harvests = useGetHarvests(filters, { enabled });

  const data = computed((): MushroomLogTimelineItem[] | undefined => {
    if (
      !log.data.value ||
      (inoculationUuid.value && !inoculation.data.value) ||
      !journalEntries.data.value ||
      !harvests.data.value
    ) {
      return undefined;
    }

    return buildMushroomLogTimeline({
      inoculation: inoculationUuid.value ? inoculation.data.value : undefined,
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
