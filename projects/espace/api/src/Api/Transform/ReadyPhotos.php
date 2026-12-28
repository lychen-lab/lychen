<?php

namespace App\Api\Transform;

use App\Api\Output\Photo;
use App\Entity\AreaProposal;
use App\Entity\AreaProposalPhoto;
use App\Storage\PhotoDownloadUrls;
use Symfony\Component\ObjectMapper\TransformCallableInterface;

/**
 * Object mapper transform giving a proposal's ready photos, in their order, each with a URL
 * that shows it for an hour at least. Whoever reads the proposal sees them: its visibility is theirs.
 *
 * @implements TransformCallableInterface<object, object>
 */
final readonly class ReadyPhotos implements TransformCallableInterface
{
    public function __construct(private PhotoDownloadUrls $urls)
    {
    }

    /**
     * @return list<Photo>
     */
    public function __invoke(mixed $value, object $source, ?object $target): array
    {
        if (!$source instanceof AreaProposal) {
            return [];
        }

        return array_map(
            fn (AreaProposalPhoto $photo): Photo => new Photo(
                (string) $photo->getUuid(),
                $this->urls->url((string) $photo->getObjectKey()),
            ),
            $source->getReadyPhotos(),
        );
    }
}
