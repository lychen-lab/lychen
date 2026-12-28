<?php

namespace App\Storage;

/**
 * Where the photos of the proposals lie: an S3 bucket (S3PhotoStorage), which the browser
 * reaches through URLs the API signs. The API reads a file once, to clean it
 * (ConfirmPhotoProcessor), and never serves one. Tests replace it.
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

    /**
     * The first $maxSize bytes of the object under this key, null when there is none.
     */
    public function read(string $key, int $maxSize): ?string;

    public function write(string $key, string $content, string $contentType): void;

    public function delete(string $key): void;

    /**
     * Creates the bucket if it does not exist yet: whether it did not.
     */
    public function createBucket(): bool;
}
