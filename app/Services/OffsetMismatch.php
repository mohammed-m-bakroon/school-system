<?php

namespace App\Services;

use App\Models\VideoUpload;
use Exception;

/** The browser sent a piece for a different position than the server has. */
class OffsetMismatch extends Exception
{
    public function __construct(public readonly VideoUpload $upload)
    {
        parent::__construct('The upload continues from byte '.$upload->received_bytes.'.');
    }
}
