import { computed } from 'vue';
import { fromDate, getLocalTimeZone, toCalendarDate, today } from '@internationalized/date';

export function useCloseToExpire(
  expirationDate?: Date,
  options: { numberOfDay: number } = { numberOfDay: 3 },
) {
  const isCloseToExpire = computed(() => {
    if (!expirationDate) {
      return false;
    }
    const timeZone = getLocalTimeZone();
    const expiration = toCalendarDate(fromDate(expirationDate, timeZone));
    const differenceInDays = expiration.compare(today(timeZone));
    return differenceInDays >= 0 && differenceInDays <= options.numberOfDay;
  });

  return {
    isCloseToExpire,
  };
}
