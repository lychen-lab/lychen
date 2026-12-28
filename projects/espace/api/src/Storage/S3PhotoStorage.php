<?php

namespace App\Storage;

use AsyncAws\Core\Exception\Http\HttpException;
use AsyncAws\S3\Input\GetObjectRequest;
use AsyncAws\S3\Input\PutObjectRequest;
use AsyncAws\S3\S3Client;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

/**
 * The photos in an S3 bucket (MinIO), through AsyncAws: a light client, PSR-free and built on
 * Symfony's HttpClient, where the AWS SDK would bring Guzzle and every AWS service.
 *
 * Two clients, as the API and the browser reach the storage at different addresses: `client`
 * (S3_ENDPOINT, from the API's network) heads, reads, writes and deletes, `presigner` (S3_PUBLIC_ENDPOINT, the
 * address the browser sees) signs the URLs, which carry their host in their signature. Signing
 * sends nothing.
 */
final readonly class S3PhotoStorage implements PhotoStorage
{
    public function __construct(
        #[Autowire(service: 'espace.s3.client')]
        private S3Client $client,
        #[Autowire(service: 'espace.s3.presigner')]
        private S3Client $presigner,
        #[Autowire(env: 'S3_BUCKET_AREA_PROPOSALS')]
        private string $bucket,
    ) {
    }

    public function presignUpload(string $key, \DateTimeImmutable $expires): string
    {
        return $this->presigner->presign(new PutObjectRequest(['Bucket' => $this->bucket, 'Key' => $key]), $expires);
    }

    public function presignDownload(string $key, \DateTimeImmutable $expires): string
    {
        return $this->presigner->presign(new GetObjectRequest([
            'Bucket' => $this->bucket,
            'Key' => $key,
        ]), $expires);
    }

    public function head(string $key): ?StoredObject
    {
        $object = $this->client->headObject(['Bucket' => $this->bucket, 'Key' => $key]);
        try {
            $object->resolve();
        } catch (HttpException $exception) {
            if (404 === $exception->getResponse()->getStatusCode()) {
                return null;
            }

            throw $exception;
        }

        return new StoredObject((int) $object->getContentLength(), $object->getContentType());
    }

    public function read(string $key, int $maxSize): ?string
    {
        $object = $this->client->getObject([
            'Bucket' => $this->bucket,
            'Key' => $key,
            'Range' => \sprintf('bytes=0-%d', $maxSize - 1),
        ]);
        try {
            $object->resolve();
        } catch (HttpException $exception) {
            if (404 === $exception->getResponse()->getStatusCode()) {
                return null;
            }

            throw $exception;
        }

        return $object->getBody()->getContentAsString();
    }

    public function write(string $key, string $content, string $contentType): void
    {
        $this->client->putObject([
            'Bucket' => $this->bucket,
            'Key' => $key,
            'Body' => $content,
            'ContentType' => $contentType,
        ])->resolve();
    }

    public function delete(string $key): void
    {
        $this->client->deleteObject(['Bucket' => $this->bucket, 'Key' => $key])->resolve();
    }

    public function createBucket(): bool
    {
        if ($this->client->bucketExists(['Bucket' => $this->bucket])->isSuccess()) {
            return false;
        }

        $this->client->createBucket(['Bucket' => $this->bucket])->resolve();

        return true;
    }
}
