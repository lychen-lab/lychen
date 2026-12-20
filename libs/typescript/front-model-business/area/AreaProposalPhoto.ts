import type { ObjectValues } from '@lychen/typescript-utils/transformers/ObjectValues';

/**
 * Where a photo stands: pending from the moment it is added until its file, uploaded straight to
 * the storage, is confirmed; ready from then on. Only a ready photo is shown.
 */
export const AREA_PROPOSAL_PHOTO_STATE = {
  Pending: 'pending',
  Ready: 'ready',
} as const;

export type AreaProposalPhotoState = ObjectValues<typeof AREA_PROPOSAL_PHOTO_STATE>;

/** The file types a photo may be. */
export const AREA_PROPOSAL_PHOTO_CONTENT_TYPE = {
  Jpeg: 'image/jpeg',
  Png: 'image/png',
  Webp: 'image/webp',
} as const;

export type AreaProposalPhotoContentType = ObjectValues<typeof AREA_PROPOSAL_PHOTO_CONTENT_TYPE>;

/**
 * A photo of an area proposal. Its file lies in the storage, which the front reaches through the
 * signed URLs the API gives, never through the API.
 */
export interface AreaProposalPhoto {
  id?: string;
  state?: AreaProposalPhotoState;
  contentType?: AreaProposalPhotoContentType;
  /** In bytes. */
  size?: number;
  /** Its rank among the proposal's ready photos, from 0: the first is the cover. */
  position?: number;
  /** Where to see it once ready, for an hour. */
  url?: string;
  /** Where to PUT its file while it is pending, for 15 minutes. */
  uploadUrl?: string;
}

/** The API's rules on a proposal's photos: how many, how heavy. */
export const AREA_PROPOSAL_PHOTO_LIMITS = {
  count: 10,
  /** In bytes: 5 MiB. */
  size: 5 * 1024 * 1024,
} as const;

/** The photo about to be uploaded: what its file will be. */
export interface AreaProposalPhotoAddInput {
  contentType: NonNullable<AreaProposalPhoto['contentType']>;
  size: NonNullable<AreaProposalPhoto['size']>;
}
