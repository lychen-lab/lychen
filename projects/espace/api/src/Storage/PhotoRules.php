<?php

namespace App\Storage;

/**
 * What a proposal's photos may be: how many, how heavy, of which types, and how long the URLs
 * the API signs for them hold.
 */
final class PhotoRules
{
    public const int MAX_PHOTOS = 10;

    /** 5 MiB. */
    public const int MAX_SIZE = 5 * 1024 * 1024;

    /**
     * The content types taken, with the extension of their objects.
     */
    public const array CONTENT_TYPES = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    public const array CONTENT_TYPE_VALUES = ['image/jpeg', 'image/png', 'image/webp'];

    /** How long the browser has to upload a photo once it got its URL. */
    public const string UPLOAD_TTL = '+15 minutes';

    /** How long a photo's URL shows it, at least (PhotoDownloadUrls). */
    public const string DOWNLOAD_TTL = '+1 hour';

    /** How long a photo may wait for its upload before PurgePendingPhotosCommand removes it. */
    public const string PENDING_TTL = '1 hour';
}
