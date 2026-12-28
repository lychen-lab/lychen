<?php

namespace App\Storage;

use Psr\Clock\ClockInterface;
use Symfony\Contracts\Cache\CacheInterface;
use Symfony\Contracts\Cache\ItemInterface;

/**
 * The URL that shows a photo: one URL for every request of a window of ten minutes, which shows
 * the photo for an hour at least after any of them. A URL signed now differs from one signed a
 * second later; this one keeps a listing's representation, and so its ETag, the same while its
 * photos are, for HTTP caches (PublicRead).
 */
final readonly class PhotoDownloadUrls
{
    public const int WINDOW_SECONDS = 600;

    public function __construct(
        private PhotoStorage $storage,
        private CacheInterface $cache,
        private ClockInterface $clock,
    ) {
    }

    public function url(string $key): string
    {
        $window = intdiv($this->clock->now()->getTimestamp(), self::WINDOW_SECONDS);
        $windowEnd = new \DateTimeImmutable('@'.(($window + 1) * self::WINDOW_SECONDS));

        return $this->cache->get(
            \sprintf('photo_download_url.%s.%d', hash('xxh3', $key), $window),
            function (ItemInterface $item) use ($key, $windowEnd): string {
                $item->expiresAt($windowEnd);

                return $this->storage->presignDownload($key, $windowEnd->modify(PhotoRules::DOWNLOAD_TTL));
            },
        );
    }
}
