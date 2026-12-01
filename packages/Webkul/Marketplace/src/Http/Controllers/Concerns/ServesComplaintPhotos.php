<?php

namespace Webkul\Marketplace\Http\Controllers\Concerns;

use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Webkul\Marketplace\Models\Complaint;

trait ServesComplaintPhotos
{
    /**
     * Stream one of the complaint's photos from private storage.
     */
    protected function photoResponse(Complaint $complaint, int $index): StreamedResponse
    {
        $path = $complaint->photos[$index] ?? abort(404);

        return Storage::disk('local')->response($path);
    }
}
