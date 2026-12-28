import type { ApiAreaProposalsUuidphotosPostData } from '@lychen/typescript-espace-api-sdk/generated/espace-api';

export type PhotoContentType = ApiAreaProposalsUuidphotosPostData['body']['contentType'];

/** The file types a photo of a proposal may be. */
export const PHOTO_CONTENT_TYPES: readonly PhotoContentType[] = [
  'image/jpeg',
  'image/png',
  'image/webp',
];
