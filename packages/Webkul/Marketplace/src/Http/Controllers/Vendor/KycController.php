<?php

namespace Webkul\Marketplace\Http\Controllers\Vendor;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Webkul\Marketplace\Enums\CertificateType;
use Webkul\Marketplace\Enums\DocumentType;
use Webkul\Marketplace\Enums\ReviewStatus;
use Webkul\Marketplace\Http\Controllers\Controller;
use Webkul\Marketplace\Repositories\VendorBankAccountRepository;
use Webkul\Marketplace\Repositories\VendorCertificateRepository;
use Webkul\Marketplace\Repositories\VendorDocumentRepository;
use Webkul\Marketplace\Services\Notifier;

class KycController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct(
        protected VendorDocumentRepository $documentRepository,
        protected VendorBankAccountRepository $bankAccountRepository,
        protected VendorCertificateRepository $certificateRepository,
        protected Notifier $notifier,
    ) {}

    /**
     * Show KYC documents, bank details and certificates.
     */
    public function index(): View
    {
        $vendor = $this->vendor()->load(['documents', 'bankAccount', 'certificates']);

        return view('marketplace::vendor.kyc', [
            'vendor' => $vendor,
            'documents' => $vendor->documents->keyBy(fn ($document) => $document->type->value),
        ]);
    }

    /**
     * Upload or re-upload a KYC document; it goes back to pending review.
     */
    public function storeDocument(Request $request, string $type): RedirectResponse
    {
        $type = DocumentType::tryFrom($type) ?? abort(404);

        $request->validate([
            'number' => ['nullable', 'string', 'max:50'],
            'file' => ['required', 'file', 'mimes:'.config('marketplace.upload.mimes'), 'max:'.config('marketplace.upload.max_kb')],
        ]);

        $this->documentRepository->saveUpload($this->vendor(), $type, $request->file('file'), $request->input('number'));

        return redirect()->route('vendor.kyc.index')
            ->with('success', trans('marketplace::app.vendor.kyc.document-uploaded'));
    }

    /**
     * Save bank details; any change sends the account back for verification, holding payouts until then.
     */
    public function updateBank(Request $request): RedirectResponse
    {
        $request->merge(['ifsc' => strtoupper(trim((string) $request->input('ifsc')))]);

        $data = $request->validate([
            'account_holder' => ['required', 'string', 'max:191'],
            'account_number' => ['required', 'regex:/^[0-9]{9,18}$/', 'confirmed'],
            'ifsc' => ['required', 'regex:/^[A-Z]{4}0[A-Z0-9]{6}$/'],
            'bank_name' => ['required', 'string', 'max:191'],
            'branch' => ['nullable', 'string', 'max:191'],
        ]);

        $vendor = $this->vendor();

        $wasVerified = $vendor->bankAccount?->status === ReviewStatus::VERIFIED;

        $vendor->bankAccount()->updateOrCreate(['vendor_id' => $vendor->id], array_merge($data, [
            'account_last4' => substr($data['account_number'], -4),
            'status' => ReviewStatus::PENDING,
            'rejection_reason' => null,
            'reviewed_at' => null,
            'reviewed_by' => null,
        ]));

        if ($wasVerified) {
            $this->notifier->admin($vendor, 'bank-changed');
        }

        return redirect()->to(route('vendor.kyc.index').'#bank')
            ->with('success', trans('marketplace::app.vendor.kyc.bank-saved'));
    }

    /**
     * Add a certificate, or renew an existing one when an id is given.
     */
    public function storeCertificate(Request $request): RedirectResponse
    {
        $vendor = $this->vendor();

        $data = $request->validate([
            'certificate_id' => ['nullable', Rule::exists('marketplace_vendor_certificates', 'id')->where('vendor_id', $vendor->id)],
            'type' => ['required', Rule::enum(CertificateType::class)],
            'number' => ['required', 'string', 'max:100'],
            'issued_on' => ['required', 'date', 'before_or_equal:today'],
            'expires_on' => ['required', 'date', 'after:today', 'after:issued_on'],
            'file' => ['required', 'file', 'mimes:'.config('marketplace.upload.mimes'), 'max:'.config('marketplace.upload.max_kb')],
        ]);

        $existing = ($data['certificate_id'] ?? null) ? $vendor->certificates()->find($data['certificate_id']) : null;

        $attributes = [
            'type' => $data['type'],
            'number' => $data['number'],
            'issued_on' => $data['issued_on'],
            'expires_on' => $data['expires_on'],
            'path' => $request->file('file')->store("marketplace/vendors/{$vendor->id}/certificates", 'local'),
            'original_name' => $request->file('file')->getClientOriginalName(),
            'status' => ReviewStatus::PENDING,
            'rejection_reason' => null,
            'expiry_notified_at' => null,
            'reviewed_at' => null,
            'reviewed_by' => null,
        ];

        if ($existing) {
            Storage::disk('local')->delete($existing->path);

            $existing->update($attributes);
        } else {
            $vendor->certificates()->create($attributes);
        }

        return redirect()->to(route('vendor.kyc.index').'#certificates')
            ->with('success', trans('marketplace::app.vendor.kyc.certificate-saved'));
    }

    /**
     * Download one of the vendor's own uploaded files.
     */
    public function download(string $kind, int $id): StreamedResponse
    {
        $relation = match ($kind) {
            'document' => 'documents',
            'certificate' => 'certificates',
            default => abort(404),
        };

        $file = $this->vendor()->{$relation}()->findOrFail($id);

        return Storage::disk('local')->download($file->path, $file->original_name);
    }
}
