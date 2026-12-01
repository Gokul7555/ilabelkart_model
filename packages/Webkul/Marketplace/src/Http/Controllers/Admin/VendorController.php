<?php

namespace Webkul\Marketplace\Http\Controllers\Admin;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Webkul\Marketplace\Enums\ReviewStatus;
use Webkul\Marketplace\Enums\VendorStatus;
use Webkul\Marketplace\Http\Controllers\Controller;
use Webkul\Marketplace\Repositories\VendorRepository;
use Webkul\Marketplace\Services\Notifier;
use Webkul\Marketplace\Services\OnboardingService;

class VendorController extends Controller
{
    /**
     * The decisions an admin can take on a submitted application, mapped to the resulting status.
     */
    public const DECISIONS = [
        'approve' => VendorStatus::ACTIVE,
        'reject' => VendorStatus::REJECTED,
        'request-changes' => VendorStatus::CHANGES_REQUESTED,
    ];

    /**
     * Create a new controller instance.
     */
    public function __construct(
        protected VendorRepository $vendorRepository,
        protected OnboardingService $onboardingService,
        protected Notifier $notifier,
    ) {}

    /**
     * List vendors by status, the review queue first.
     */
    public function index(Request $request): View
    {
        $status = VendorStatus::tryFrom((string) $request->query('status', VendorStatus::UNDER_REVIEW->value))?->value;

        return view('marketplace::admin.vendors.index', [
            'status' => $status,
            'counts' => $this->vendorRepository->statusCounts(),
            'vendors' => $this->vendorRepository->paginateForReview($status, $request->query('search')),
            'onboardingService' => $this->onboardingService,
        ]);
    }

    /**
     * Show everything the admin needs to review a vendor.
     */
    public function view(int $id): View
    {
        $vendor = $this->vendorRepository->with(['owner', 'documents', 'bankAccount', 'certificates', 'capability', 'reviewer'])->findOrFail($id);

        return view('marketplace::admin.vendors.view', [
            'vendor' => $vendor,
            'steps' => $this->onboardingService->steps($vendor),
            'readyForApproval' => $this->onboardingService->isReadyForApproval($vendor),
        ]);
    }

    /**
     * Approve, reject or ask for changes on an application.
     */
    public function decide(Request $request, int $id): RedirectResponse
    {
        $data = $request->validate([
            'decision' => ['required', Rule::in(array_keys(self::DECISIONS))],
            'note' => ['required_unless:decision,approve', 'nullable', 'string', 'max:2000'],
        ]);

        $vendor = $this->vendorRepository->findOrFail($id);

        if (
            $data['decision'] === 'approve'
            && ! $this->onboardingService->isReadyForApproval($vendor)
        ) {
            return back()->with('error', trans('marketplace::app.admin.vendors.view.not-ready'));
        }

        Event::dispatch('marketplace.vendor.decide.before', [$vendor, $data['decision']]);

        $vendor = $this->vendorRepository->update([
            'status' => self::DECISIONS[$data['decision']],
            'review_note' => $data['note'] ?? null,
            'reviewed_at' => now(),
            'reviewed_by' => auth()->guard('admin')->id(),
            'approved_at' => $data['decision'] === 'approve' ? now() : $vendor->approved_at,
        ], $vendor->id);

        Event::dispatch('marketplace.vendor.decide.after', [$vendor, $data['decision']]);

        $this->notifier->vendor($vendor, 'application-'.$data['decision'], [], $data['note'] ?? null);

        return redirect()->route('admin.marketplace.vendors.view', $vendor->id)
            ->with('success', trans('marketplace::app.admin.vendors.view.decided-'.$data['decision']));
    }

    /**
     * Verify or reject a KYC document.
     */
    public function reviewDocument(Request $request, int $id, int $documentId): RedirectResponse
    {
        $vendor = $this->vendorRepository->findOrFail($id);

        $document = $vendor->documents()->findOrFail($documentId);

        $this->applyReview($request, $document);

        $this->notifier->vendor($vendor, 'document-'.$document->status->value, [
            'type' => trans('marketplace::app.document-types.'.$document->type->value),
        ], $document->rejection_reason);

        return back()->with('success', trans('marketplace::app.admin.vendors.view.reviewed'));
    }

    /**
     * Verify or reject the vendor's bank account.
     */
    public function reviewBank(Request $request, int $id): RedirectResponse
    {
        $vendor = $this->vendorRepository->findOrFail($id);

        $account = $vendor->bankAccount ?? abort(404);

        $this->applyReview($request, $account);

        $this->notifier->vendor($vendor, 'bank-'.$account->status->value, [], $account->rejection_reason);

        return back()->with('success', trans('marketplace::app.admin.vendors.view.reviewed'));
    }

    /**
     * Verify or reject a certificate.
     */
    public function reviewCertificate(Request $request, int $id, int $certificateId): RedirectResponse
    {
        $vendor = $this->vendorRepository->findOrFail($id);

        $certificate = $vendor->certificates()->findOrFail($certificateId);

        $this->applyReview($request, $certificate);

        Event::dispatch('marketplace.certificate.reviewed', $certificate);

        $this->notifier->vendor($vendor, 'certificate-'.$certificate->status->value, [
            'type' => trans('marketplace::app.certificate-types.'.$certificate->type->value),
        ], $certificate->rejection_reason);

        return back()->with('success', trans('marketplace::app.admin.vendors.view.reviewed'));
    }

    /**
     * Download a file a vendor uploaded.
     */
    public function download(int $id, string $kind, int $fileId): StreamedResponse
    {
        $vendor = $this->vendorRepository->findOrFail($id);

        $relation = match ($kind) {
            'document' => 'documents',
            'certificate' => 'certificates',
            default => abort(404),
        };

        $file = $vendor->{$relation}()->findOrFail($fileId);

        return Storage::disk('local')->download($file->path, $file->original_name);
    }

    /**
     * Validate a verify/reject review and store it on the reviewed record.
     *
     * @param  Model  $record
     */
    protected function applyReview(Request $request, $record): void
    {
        $data = $request->validate([
            'status' => ['required', Rule::in([ReviewStatus::VERIFIED->value, ReviewStatus::REJECTED->value])],
            'reason' => ['required_if:status,rejected', 'nullable', 'string', 'max:500'],
        ]);

        $record->update([
            'status' => $data['status'],
            'rejection_reason' => $data['status'] === ReviewStatus::REJECTED->value ? $data['reason'] : null,
            'reviewed_at' => now(),
            'reviewed_by' => auth()->guard('admin')->id(),
        ]);
    }
}
