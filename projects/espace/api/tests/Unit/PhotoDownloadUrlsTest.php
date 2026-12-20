<?php

namespace App\Tests\Unit;

use App\Storage\PhotoDownloadUrls;
use App\Tests\Utils\InMemoryPhotoStorage;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Cache\Adapter\ArrayAdapter;
use Symfony\Component\Clock\MockClock;

class PhotoDownloadUrlsTest extends TestCase
{
    public function testOneUrlServesAWindowAndShowsThePhotoAnHourAfterAnyOfItsRequests(): void
    {
        $clock = new MockClock('2026-12-20 10:00:00 UTC');
        $urls = new PhotoDownloadUrls(new InMemoryPhotoStorage(), new ArrayAdapter(), $clock);

        $first = $urls->url('photo.jpg');
        $clock->sleep(PhotoDownloadUrls::WINDOW_SECONDS - 1);
        self::assertSame($first, $urls->url('photo.jpg'));
        self::assertNotSame($first, $urls->url('other.jpg'));

        // Valid an hour after the last moment it is served.
        $expires = (int) substr($first, (int) strrpos($first, '=') + 1);
        self::assertSame($clock->now()->getTimestamp() + 1 + 3600, $expires);

        $clock->sleep(1);
        self::assertNotSame($first, $urls->url('photo.jpg'));
    }
}
