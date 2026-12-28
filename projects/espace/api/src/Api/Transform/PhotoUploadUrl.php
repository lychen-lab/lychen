<?php

namespace App\Api\Transform;

use App\Entity\AreaProposalPhoto;
use App\Storage\PhotoRules;
use App\Storage\PhotoStorage;
use Symfony\Component\ObjectMapper\TransformCallableInterface;

/**
 * Object mapper transform signing a pending photo's upload URL (null once it is ready): the
 * browser PUTs the file there, straight to the storage.
 *
 * @implements TransformCallableInterface<object, object>
 */
final readonly class PhotoUploadUrl implements TransformCallableInterface
{
    public function __construct(private PhotoStorage $storage)
    {
    }

    public function __invoke(mixed $value, object $source, ?object $target): mixed
    {
        if (!$source instanceof AreaProposalPhoto || $source->isReady() || !\is_string($value)) {
            return null;
        }

        return $this->storage->presignUpload($value, new \DateTimeImmutable(PhotoRules::UPLOAD_TTL));
    }
}
