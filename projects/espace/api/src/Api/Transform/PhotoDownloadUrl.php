<?php

namespace App\Api\Transform;

use App\Entity\AreaProposalPhoto;
use App\Storage\PhotoRules;
use App\Storage\PhotoStorage;
use Symfony\Component\ObjectMapper\TransformCallableInterface;

/**
 * Object mapper transform signing a ready photo's URL (null while pending): the API hands the
 * storage's address over, never the file.
 *
 * @implements TransformCallableInterface<object, object>
 */
final readonly class PhotoDownloadUrl implements TransformCallableInterface
{
    public function __construct(private PhotoStorage $storage)
    {
    }

    public function __invoke(mixed $value, object $source, ?object $target): mixed
    {
        if (!$source instanceof AreaProposalPhoto || !$source->isReady() || !\is_string($value)) {
            return null;
        }

        return $this->storage->presignDownload($value, new \DateTimeImmutable(PhotoRules::DOWNLOAD_TTL));
    }
}
