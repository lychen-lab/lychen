<?php

namespace App\Storage;

/**
 * Where the photos of the proposals lie: an S3 bucket (S3PhotoStorage), which the browser
 * reaches through URLs the API signs. The API never streams a file. Tests replace it.
 */
interface PhotoStorage
{
    /**
     * A URL to PUT this object before $expires. It holds the PUT to nothing else: a presigned URL
     * signs neither the content type nor the size, so ConfirmPhotoProcessor checks what came.
     */
    public function presignUpload(string $key, \DateTimeImmutable $expires): string;

    /**
     * A URL to GET this object until $expires.
     */
    public function presignDownload(string $key, \DateTimeImmutable $expires): string;

    /**
     * What the storage holds under this key, null when nothing.
     */
    public function head(string $key): ?StoredObject;

    public function delete(string $key): void;

    /**
     * Creates the bucket if it does not exist yet: whether it did not.
     */
    public function createBucket(): bool;
}
