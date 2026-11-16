<?php

namespace App\Enums;

enum VideoUploadStatus: string
{
    /** Pieces are still arriving from the browser. */
    case Receiving = 'receiving';

    /** The whole file is on the school server; VdoCipher was not reached yet. */
    case Received = 'received';

    /** Waiting for, or in the middle of, sending the file to VdoCipher. */
    case Sending = 'sending';

    /** VdoCipher has the file (it may still be processing it for playback). */
    case Done = 'done';

    /** Sending to VdoCipher failed after several tries. It can be retried. */
    case Failed = 'failed';
}
