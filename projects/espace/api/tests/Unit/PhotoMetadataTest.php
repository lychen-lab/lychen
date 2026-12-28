<?php

namespace App\Tests\Unit;

use App\Storage\PhotoMetadata;
use App\Storage\PhotoRules;
use App\Tests\Utils\TestImage;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\TestWith;
use PHPUnit\Framework\TestCase;

/**
 * What is left of a photo once its metadata are gone: the same pixels, the same way up.
 */
class PhotoMetadataTest extends TestCase
{
    #[DataProvider('types')]
    public function testNothingButTheImageIsLeft(string $contentType): void
    {
        $photo = TestImage::of($contentType);
        self::assertStringContainsString(TestImage::SECRET, $photo);

        $stripped = (string) PhotoMetadata::strip($photo, $contentType);

        self::assertStringNotContainsString(TestImage::SECRET, $stripped);
        self::assertSame([1, 1, $contentType], self::describe($stripped));
        // Stripping it again changes nothing: what was written is read back.
        self::assertSame($stripped, PhotoMetadata::strip($stripped, $contentType));
    }

    #[DataProvider('types')]
    public function testThePhotoStaysTheSameWayUp(string $contentType): void
    {
        $turned = (string) PhotoMetadata::strip(TestImage::of($contentType, orientation: 6), $contentType);
        self::assertStringContainsString("MM\0*\0\0\0\x08\0\1\x01\x12\0\3\0\0\0\1\0\6\0\0", $turned);

        // Upright, there is nothing to say.
        $upright = (string) PhotoMetadata::strip(TestImage::of($contentType, orientation: 1), $contentType);
        self::assertStringNotContainsString("MM\0*", $upright);
        self::assertStringNotContainsString("II*\0", $upright);
    }

    public function testTheColoursAreKept(): void
    {
        self::assertStringContainsString("ICC_PROFILE\0\1\1colours", (string) PhotoMetadata::strip(TestImage::of('image/jpeg'), 'image/jpeg'));
        self::assertStringContainsString('gAMA', (string) PhotoMetadata::strip(TestImage::of('image/png'), 'image/png'));
        self::assertStringContainsString('ICCP', (string) PhotoMetadata::strip(TestImage::of('image/webp'), 'image/webp'));
    }

    public function testTheScanOfAJpegIsLeftAsItIs(): void
    {
        $stripped = (string) PhotoMetadata::strip(TestImage::of('image/jpeg'), 'image/jpeg');

        self::assertStringEndsWith("\x3F\xFF\0\xFF\xD0\x3F\xFF\xD9", $stripped);
    }

    public function testTheExifReaderOfPhpFindsTheOrientation(): void
    {
        $stream = fopen('php://memory', 'r+');
        self::assertIsResource($stream);
        fwrite($stream, (string) PhotoMetadata::strip(TestImage::of('image/jpeg', orientation: 8), 'image/jpeg'));
        rewind($stream);

        self::assertSame(8, ((array) exif_read_data($stream))['Orientation'] ?? null);
    }

    #[TestWith(['image/jpeg', '<html><script>alert(1)</script></html>'])]
    #[TestWith(['image/png', '<html></html>'])]
    #[TestWith(['image/webp', 'RIFF'])]
    #[TestWith(['image/jpeg', ''])]
    #[TestWith(['image/jpeg', "\xFF\xD8\xFF\xE1\xFF\xFF"])]
    #[TestWith(['image/jpeg', "\xFF\xD8\xFF\xD9"])]
    #[TestWith(['image/png', "\x89PNG\r\n\x1A\n\xFF\xFF\xFF\xFFIHDR"])]
    #[TestWith(['image/gif', 'GIF89a'])]
    public function testWhatIsNoSuchImageIsRefused(string $contentType, string $content): void
    {
        self::assertNull(PhotoMetadata::strip($content, $contentType));
    }

    #[DataProvider('types')]
    public function testAnotherTypeOfImageIsRefused(string $contentType): void
    {
        foreach (PhotoRules::CONTENT_TYPE_VALUES as $other) {
            if ($other !== $contentType) {
                self::assertNull(PhotoMetadata::strip(TestImage::of($other), $contentType));
            }
        }
    }

    /** A block that lies about its offsets or its counts is read as having no orientation. */
    #[TestWith(["II*\0\xFF\xFF\xFF\x7F"])]
    #[TestWith(["II*\0\x08\0\0\0\xFF\xFF"])]
    #[TestWith(["II*\0\x08\0\0\0\1\0\x12\1\3\0\1\0\0\0\x63\0\0\0"])]
    #[TestWith(['none'])]
    public function testABrokenExifBlockIsDropped(string $exif): void
    {
        // Before the first table of an upright photo, so that it is the last block read.
        $segment = "\xFF\xE1".pack('n', 8 + \strlen($exif))."Exif\0\0".$exif;
        $photo = str_replace("\xFF\xDB", $segment."\xFF\xDB", TestImage::of('image/jpeg', orientation: 1));

        $stripped = PhotoMetadata::strip($photo, 'image/jpeg');

        self::assertIsString($stripped);
        self::assertStringNotContainsString("MM\0*", $stripped);
    }

    /** @return iterable<string, array{string}> */
    public static function types(): iterable
    {
        foreach (PhotoRules::CONTENT_TYPE_VALUES as $type) {
            yield $type => [$type];
        }
    }

    /** @return array{int, int, string}|null */
    private static function describe(string $image): ?array
    {
        $info = getimagesizefromstring($image);

        return false === $info ? null : [$info[0], $info[1], $info['mime']];
    }
}
