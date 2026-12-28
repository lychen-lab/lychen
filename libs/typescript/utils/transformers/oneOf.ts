/**
 * The value as one of the constants the front knows, or undefined for any other, such as a
 * workflow place the API added since:
 *
 *   const MUSHROOM_LOG_STATE = { Prepared: 'prepared', Fruiting: 'fruiting' } as const;
 *
 *   const state = oneOf(MUSHROOM_LOG_STATE, log.state);
 */
export function oneOf<T extends string>(
  constants: Readonly<Record<string, T>>,
  value: string | null | undefined,
): T | undefined {
  return Object.values(constants).find((constant) => constant === value);
}
