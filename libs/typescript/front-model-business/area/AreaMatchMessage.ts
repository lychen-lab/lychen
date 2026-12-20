import type { PersonName } from '../person/PersonName';
import type { AreaMatch } from './AreaMatch';

/**
 * A message of a contact's conversation. Plain text: show it as text, never as HTML. Every field
 * is optional, as for every concept.
 */
export interface AreaMatchMessage {
  id?: string;
  matchId?: AreaMatch['id'];
  content?: string;
  author?: PersonName;
  /** Whether the user wrote it; undefined in a live update. */
  mine?: boolean;
  createdAt?: Date;
  /** When the other party read it. */
  readAt?: Date;
}

/** What the message box gives. */
export interface AreaMatchMessageInput {
  content: NonNullable<AreaMatchMessage['content']>;
}
