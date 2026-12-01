<?php

namespace Webkul\Marketplace\Repositories;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Webkul\Core\Eloquent\Repository;
use Webkul\Marketplace\Contracts\VendorDocument;
use Webkul\Marketplace\Enums\DocumentType;
use Webkul\Marketplace\Enums\ReviewStatus;
use Webkul\Marketplace\Models\Vendor;

class VendorDocumentRepository extends Repository
{
    /**
     * Specify the model class name.
     */
    public function model(): string
    {
        return VendorDocument::class;
    }

    /**
     * Store an uploaded document, replacing any earlier upload of the same type and resetting it to pending.
     */
    public function saveUpload(Vendor $vendor, DocumentType $type, UploadedFile $file, ?string $number): VendorDocument
    {
        $existing = $vendor->documents()->where('type', $type->value)->first();

        $path = $file->store("marketplace/vendors/{$vendor->id}/kyc-documents", 'local');

        if ($existing) {
            Storage::disk('local')->delete($existing->path);
        }

        return $vendor->documents()->updateOrCreate(['type' => $type->value], [
            'number' => $number,
            'path' => $path,
            'original_name' => $file->getClientOriginalName(),
            'status' => ReviewStatus::PENDING,
            'rejection_reason' => null,
            'reviewed_at' => null,
            'reviewed_by' => null,
        ]);
    }
}
