const DAY_IN_MS = 24 * 60 * 60 * 1000;

/** The local midnight of the day `date` falls on. */
function startOfDay(date: Date): number {
  return new Date(date.getFullYear(), date.getMonth(), date.getDate()).getTime();
}

/**
 * How long ago the day of `date` was, seen from the day of `now`, both in local time: "aujourd’hui",
 * "hier", "il y a 3 jours", then in weeks, months and years ("il y a 2 semaines") as it gets older.
 */
export function formatRelativeDay(date: Date, now: Date, locale: string): string {
  // A day with a change of clock lasts 23 or 25 hours: rounding gives whole days.
  const days = Math.round((startOfDay(date) - startOfDay(now)) / DAY_IN_MS);
  const format = new Intl.RelativeTimeFormat(locale, { numeric: 'auto' });

  if (Math.abs(days) < 7) {
    return format.format(days, 'day');
  }
  if (Math.abs(days) < 30) {
    return format.format(Math.round(days / 7), 'week');
  }
  if (Math.abs(days) < 365) {
    return format.format(Math.round(days / 30), 'month');
  }
  return format.format(Math.round(days / 365), 'year');
}
