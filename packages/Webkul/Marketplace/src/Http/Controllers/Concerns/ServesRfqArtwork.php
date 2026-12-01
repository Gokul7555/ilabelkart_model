<?php

namespace Webkul\Marketplace\Http\Controllers\Concerns;

use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Webkul\Marketplace\Models\Rfq;

trait ServesRfqArtwork
{
    /**
     * Download one of the request's artwork files from private storage, always as an attachment.
     */
    protected function artworkResponse(Rfq $rfq, int $index): StreamedResponse
    {
        $file = $rfq->artwork[$index] ?? abort(404);

        return Storage::disk('local')->download($file['path'], $file['name']);
    }
}
