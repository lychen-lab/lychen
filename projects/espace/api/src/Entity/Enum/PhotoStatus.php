<?php

namespace App\Entity\Enum;

/**
 * Where a photo stands: `pending` from the upload URL until the API has checked the file the
 * browser sent to the storage, `ready` from then on. Only a ready photo is shown.
 */
enum PhotoStatus: string
{
    case Pending = 'pending';
    case Ready = 'ready';
}
