<?php

namespace App\Tests\Utils;

/**
 * Small images written by hand, as the image has no graphics extension: the structure of a real
 * file, with a pixel at most, the metadata a camera adds and, when asked, the size of a photo.
 */
final class TestImage
{
    /** What the metadata say, and no photo given to anyone may hold. */
    public const string SECRET = 'GPS 45.767634,4.834312';

    /**
     * An image of this type with an EXIF block (its orientation, a comment naming the position)
     * and, padded with metadata, of $size bytes.
     */
    public static function of(string $contentType, ?int $size = null, int $orientation = 6): string
    {
        $image = self::build($contentType, $orientation, 0);
        if (null === $size) {
            return $image;
        }

        // Written again with the padding that is missing: a chunk adds its own few bytes once.
        $padding = $size - \strlen($image);
        for ($attempt = 0; $attempt < 4 && $padding > 0; ++$attempt) {
            $image = self::build($contentType, $orientation, $padding);
            if (\strlen($image) === $size) {
                return $image;
            }
            $padding -= \strlen($image) - $size;
        }

        throw new \LogicException(\sprintf('No %s of %d bytes.', $contentType, $size));
    }

    /** The TIFF block of the EXIF metadata: the orientation, then the position as a description. */
    public static function exif(int $orientation): string
    {
        $entries = pack('vvVvv', 0x0112, 3, 1, $orientation, 0)
            .pack('vvVV', 0x010E, 2, \strlen(self::SECRET) + 1, 8 + 2 + 2 * 12 + 4);

        return "II*\0".pack('V', 8).pack('v', 2).$entries.pack('V', 0).self::SECRET."\0";
    }

    private static function build(string $contentType, int $orientation, int $padding): string
    {
        return match ($contentType) {
            'image/jpeg' => self::jpeg($orientation, $padding),
            'image/png' => self::png($orientation, $padding),
            'image/webp' => self::webp($orientation, $padding),
            default => throw new \LogicException('No test image of type '.$contentType),
        };
    }

    private static function jpeg(int $orientation, int $padding): string
    {
        $segment = static fn (int $marker, string $data): string => "\xFF".\chr($marker).pack('n', \strlen($data) + 2).$data;
        $image = "\xFF\xD8"
            .$segment(0xE0, "JFIF\0\1\1\0\0\1\0\1\0\0")
            .$segment(0xE1, "Exif\0\0".self::exif($orientation))
            .$segment(0xE1, "http://ns.adobe.com/xap/1.0/\0<x>".self::SECRET.'</x>')
            .$segment(0xE2, "ICC_PROFILE\0\1\1colours")
            .$segment(0xE2, "MPF\0".self::SECRET)
            .$segment(0xED, "Photoshop 3.0\0".self::SECRET)
            .$segment(0xFE, self::SECRET);
        for ($left = $padding; $left > 0; $left -= 60_000) {
            $image .= $segment(0xFE, str_repeat('x', min($left, 60_000)));
        }

        return $image
            .$segment(0xDB, "\0".str_repeat("\1", 64))
            .$segment(0xC0, "\x08\0\1\0\1\1\1\x11\0")
            .$segment(0xC4, "\0\1".str_repeat("\0", 15)."\0")
            .$segment(0xC4, "\x10\1".str_repeat("\0", 15)."\0")
            // A stuffed FF and a restart marker: neither ends the scan.
            .$segment(0xDA, "\1\1\0\0\x3F\0")."\x3F\xFF\0\xFF\xD0\x3F"
            ."\xFF\xD9"
            // What a phone writes after the image: another one, or a film.
            ."\xFF\xD8".$segment(0xE1, "Exif\0\0".self::exif($orientation))."\xFF\xD9";
    }

    private static function png(int $orientation, int $padding): string
    {
        $chunk = static fn (string $type, string $data): string => pack('N', \strlen($data)).$type.$data.pack('N', crc32($type.$data));

        return "\x89PNG\r\n\x1A\n"
            .$chunk('IHDR', pack('NN', 1, 1)."\x08\0\0\0\0")
            .$chunk('gAMA', pack('N', 45455))
            .$chunk('eXIf', self::exif($orientation))
            .$chunk('tEXt', "Comment\0".self::SECRET.str_repeat('x', $padding))
            .$chunk('IDAT', (string) gzcompress("\0\0"))
            .$chunk('iTXt', "XML:com.adobe.xmp\0\0\0\0\0".self::SECRET)
            .$chunk('IEND', '')
            .self::SECRET;
    }

    private static function webp(int $orientation, int $padding): string
    {
        $chunk = static fn (string $type, string $data): string => $type.pack('V', \strlen($data)).$data.str_repeat("\0", \strlen($data) % 2);
        // An odd size cannot come from the padded chunks: the bytes after the file give it.
        $body = 'WEBP'
            // ICC, EXIF and XMP, on a canvas of one pixel.
            .$chunk('VP8X', "\x2C\0\0\0".str_repeat("\0", 6))
            .$chunk('ICCP', 'colour')
            .$chunk('VP8L', "\x2F\0\0\0\0\x07\x10\x11\x11\x88\x88\xFE\x07\0")
            .$chunk('EXIF', self::exif($orientation))
            .$chunk('XMP ', self::SECRET);

        return 'RIFF'.pack('V', \strlen($body)).$body.self::SECRET.str_repeat('x', $padding);
    }
}
