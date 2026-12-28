<?php

namespace App\Storage;

/**
 * Removes a photo's metadata: the EXIF block of a phone holds the position it was taken at, which
 * the API otherwise only gives rounded (PublicLocation).
 *
 * The pixels are not decoded, nor encoded again: a file is a list of blocks, of which only those
 * needed to show the image are kept. A block that is not known is dropped, as is anything after
 * the image (phones add a second one there, or a film). Two are worth keeping: the colour profile,
 * and the orientation, without which a phone's photo lies on its side.
 */
final class PhotoMetadata
{
    private const string PNG_SIGNATURE = "\x89PNG\r\n\x1A\n";

    /** What a PNG shows: its image, its colours, its transparency, its animation. */
    private const array PNG_CHUNKS = [
        'IHDR', 'PLTE', 'IDAT', 'IEND', 'tRNS', 'bKGD', 'pHYs',
        'cHRM', 'gAMA', 'iCCP', 'sBIT', 'sRGB', 'cICP', 'mDCV', 'cLLI',
        'acTL', 'fcTL', 'fdAT',
    ];

    private const array WEBP_CHUNKS = ['VP8 ', 'VP8L', 'VP8X', 'ALPH', 'ANIM', 'ANMF', 'ICCP'];

    /** The flags of a VP8X chunk that announce the EXIF and XMP ones. */
    private const int WEBP_HAS_EXIF = 0x08;
    private const int WEBP_HAS_XMP = 0x04;

    private const int UPRIGHT = 1;

    /**
     * The image without its metadata, or null when the content is not an image of this type.
     */
    public static function strip(string $content, string $contentType): ?string
    {
        return match ($contentType) {
            'image/jpeg' => self::stripJpeg($content),
            'image/png' => self::stripPng($content),
            'image/webp' => self::stripWebp($content),
            default => null,
        };
    }

    /**
     * A JPEG: segments of a marker (FF xx) and a length, then the scans, whose data runs until the
     * next marker, up to the end of the image (FF D9).
     */
    private static function stripJpeg(string $content): ?string
    {
        if (!str_starts_with($content, "\xFF\xD8\xFF")) {
            return null;
        }

        $jfif = '';
        $kept = '';
        $orientation = self::UPRIGHT;
        $hasScan = false;
        $offset = 2;
        while ($offset + 4 <= \strlen($content)) {
            if ("\xFF" !== $content[$offset]) {
                return null;
            }
            $marker = \ord($content[$offset + 1]);
            if (0xFF === $marker) {
                // Any number of FF may come before a marker.
                ++$offset;

                continue;
            }
            if (0xD9 === $marker) {
                break;
            }

            $end = $offset + 2 + self::integer('n', $content, $offset + 2);
            if ($end < $offset + 4 || $end > \strlen($content)) {
                return null;
            }
            $data = substr($content, $offset + 4, $end - $offset - 4);
            if (0xDA === $marker) {
                $hasScan = true;
                // Within a scan, FF 00 is a byte of data, FF D0 to FF D7 a restart.
                $end = 1 === preg_match('/\xFF(?![\x00\xD0-\xD7])/', $content, $matches, \PREG_OFFSET_CAPTURE, $end)
                    ? $matches[0][1]
                    : \strlen($content);
            }
            $segment = substr($content, $offset, $end - $offset);
            $offset = $end;

            if (0xE0 === $marker) {
                $jfif = str_starts_with($data, "JFIF\0") ? $segment : $jfif;
            } elseif (0xE1 === $marker && str_starts_with($data, "Exif\0\0")) {
                $orientation = self::orientation(substr($data, 6));
            } elseif ($marker < 0xE0 || 0xEE === $marker || (0xE2 === $marker && str_starts_with($data, "ICC_PROFILE\0"))) {
                // The image itself, and how to read its colours (Adobe's segment, the profile).
                $kept .= $segment;
            }
        }
        if (!$hasScan) {
            return null;
        }

        $exif = self::UPRIGHT === $orientation ? '' : "Exif\0\0".self::exif($orientation);

        return "\xFF\xD8".$jfif.('' === $exif ? '' : "\xFF\xE1".pack('n', \strlen($exif) + 2).$exif).$kept."\xFF\xD9";
    }

    /**
     * A PNG: a signature, then chunks of a length, a type, their data and a checksum.
     */
    private static function stripPng(string $content): ?string
    {
        if (!str_starts_with($content, self::PNG_SIGNATURE)) {
            return null;
        }

        $header = '';
        $kept = '';
        $orientation = self::UPRIGHT;
        $offset = \strlen(self::PNG_SIGNATURE);
        while ($offset + 12 <= \strlen($content)) {
            $length = self::integer('N', $content, $offset);
            $type = substr($content, $offset + 4, 4);
            $end = $offset + 12 + $length;
            if ($end > \strlen($content) || ('' === $header) !== ('IHDR' === $type)) {
                return null;
            }

            if ('IHDR' === $type) {
                $header = substr($content, $offset, $end - $offset);
            } elseif ('eXIf' === $type) {
                $orientation = self::orientation(substr($content, $offset + 8, $length));
            } elseif (\in_array($type, self::PNG_CHUNKS, true)) {
                $kept .= substr($content, $offset, $end - $offset);
            }
            $offset = $end;

            if ('IEND' === $type) {
                $exif = self::UPRIGHT === $orientation ? '' : self::exif($orientation);

                return self::PNG_SIGNATURE.$header
                    .('' === $exif ? '' : pack('N', \strlen($exif)).'eXIf'.$exif.pack('N', crc32('eXIf'.$exif)))
                    .$kept;
            }
        }

        return null;
    }

    /**
     * A WebP: a RIFF header with the size of the rest, then chunks of a type, a length and their
     * data, padded to an even size.
     */
    private static function stripWebp(string $content): ?string
    {
        if (\strlen($content) < 12 || !str_starts_with($content, 'RIFF') || 'WEBP' !== substr($content, 8, 4)) {
            return null;
        }

        $extended = null;
        $kept = '';
        $orientation = self::UPRIGHT;
        $offset = 12;
        $size = min(\strlen($content), 8 + self::integer('V', $content, 4));
        while ($offset + 8 <= $size) {
            $type = substr($content, $offset, 4);
            $length = self::integer('V', $content, $offset + 4);
            if ($offset + 8 + $length > $size) {
                return null;
            }
            $data = substr($content, $offset + 8, $length);
            $offset += 8 + $length + $length % 2;

            if ('VP8X' === $type) {
                if ($length < 10) {
                    return null;
                }
                $extended = $data;
            } elseif ('EXIF' === $type) {
                // Some writers put the JPEG's prefix before the block.
                $orientation = self::orientation(str_starts_with($data, "Exif\0\0") ? substr($data, 6) : $data);
            } elseif (\in_array($type, self::WEBP_CHUNKS, true)) {
                $kept .= self::riffChunk($type, $data);
            }
        }
        if ('' === $kept) {
            return null;
        }

        if (null !== $extended) {
            $isTurned = self::UPRIGHT !== $orientation;
            $flags = \ord($extended[0]) & ~self::WEBP_HAS_EXIF & ~self::WEBP_HAS_XMP;
            $extended[0] = \chr($flags | ($isTurned ? self::WEBP_HAS_EXIF : 0));
            $kept = self::riffChunk('VP8X', $extended).$kept.($isTurned ? self::riffChunk('EXIF', self::exif($orientation)) : '');
        }

        return 'RIFF'.pack('V', \strlen($kept) + 4).'WEBP'.$kept;
    }

    private static function riffChunk(string $type, string $data): string
    {
        return $type.pack('V', \strlen($data)).$data.str_repeat("\0", \strlen($data) % 2);
    }

    /**
     * The orientation an EXIF block gives (1 to 8), upright when it gives none that can be read.
     * The block is a TIFF: a byte order, then the offset of a list of entries of 12 bytes.
     */
    private static function orientation(string $exif): int
    {
        [$short, $long] = str_starts_with($exif, 'II') ? ['v', 'V'] : ['n', 'N'];
        if (\strlen($exif) < 8) {
            return self::UPRIGHT;
        }

        $list = self::integer($long, $exif, 4);
        $count = $list + 2 <= \strlen($exif) ? self::integer($short, $exif, $list) : 0;
        for ($entry = $list + 2; $count > 0 && $entry + 12 <= \strlen($exif); $entry += 12, --$count) {
            if (0x0112 === self::integer($short, $exif, $entry)) {
                $orientation = self::integer($short, $exif, $entry + 8);

                return $orientation >= 1 && $orientation <= 8 ? $orientation : self::UPRIGHT;
            }
        }

        return self::UPRIGHT;
    }

    /**
     * An EXIF block that gives the orientation (tag 0112, one short), and nothing else.
     */
    private static function exif(int $orientation): string
    {
        return "MM\0*".pack('N', 8).pack('n', 1).pack('nnNnn', 0x0112, 3, 1, $orientation, 0).pack('N', 0);
    }

    /**
     * The unsigned integer at this offset, in one of pack()'s formats: n or v (2 bytes), N or V (4).
     * The caller checks that the bytes are there.
     */
    private static function integer(string $format, string $content, int $offset): int
    {
        $values = unpack($format, $content, $offset);
        if (false === $values || !\is_int($values[1])) {
            throw new \LogicException('No integer to read there.');
        }

        return $values[1];
    }
}
