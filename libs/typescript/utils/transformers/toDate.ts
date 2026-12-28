/** An ISO 8601 date or date-time, as an API gives it, as a Date: undefined when there is none. */
export function toDate(value: string | null | undefined): Date | undefined {
  return value ? new Date(value) : undefined;
}
