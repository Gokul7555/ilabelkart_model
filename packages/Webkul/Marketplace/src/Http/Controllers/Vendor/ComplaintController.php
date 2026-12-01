<?php

namespace Webkul\Marketplace\Http\Controllers\Vendor;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Webkul\Marketplace\Enums\ComplaintStatus;
use Webkul\Marketplace\Http\Controllers\Concerns\ServesComplaintPhotos;
use Webkul\Marketplace\Http\Controllers\Controller;
use Webkul\Marketplace\Models\Complaint;
use Webkul\Marketplace\Repositories\ComplaintRepository;
use Webkul\Marketplace\Services\ComplaintService;

class ComplaintController extends Controller
{
    use ServesComplaintPhotos;

    /**
     * Create a new controller instance.
     */
    public function __construct(
        protected ComplaintRepository $complaintRepository,
        protected ComplaintService $complaintService,
    ) {}

    /**
     * List the vendor's complaints by status.
     */
    public function index(Request $request): View
    {
        $status = ComplaintStatus::tryFrom((string) $request->query('status'))?->value;

        return view('marketplace::vendor.complaints.index', [
            'status' => $status,
            'counts' => $this->complaintRepository->statusCounts($this->vendor()->id),
            'complaints' => $this->complaintRepository->paginateFiltered($this->vendor()->id, $status),
        ]);
    }

    /**
     * Show a complaint with the buyer's photos and the response form.
     */
    public function show(int $id): View
    {
        $complaint = $this->findOwn($id);

        return view('marketplace::vendor.complaints.show', [
            'complaint' => $complaint,
            'suggestedRefund' => $this->complaintService->suggestedRefund($complaint),
            'maxRefund' => $this->complaintService->maxRefund($complaint),
        ]);
    }

    /**
     * Accept the complaint with a refund or a reprint.
     */
    public function accept(Request $request, int $id): RedirectResponse
    {
        $data = $request->validate([
            'resolution' => ['required', Rule::in(Complaint::RESOLUTIONS)],
            'amount' => ['required_if:resolution,refund', 'nullable', 'numeric', 'min:0.01'],
            'note' => ['nullable', 'string', 'max:1000'],
        ]);

        return $this->attempt(
            fn () => $this->complaintService->vendorAccept($this->findOwn($id), $data['resolution'], filled($data['amount'] ?? null) ? (float) $data['amount'] : null, $data['note'] ?? null),
            'marketplace::app.complaints.flash.accepted'
        );
    }

    /**
     * Dispute the complaint; an admin will decide.
     */
    public function dispute(Request $request, int $id): RedirectResponse
    {
        $data = $request->validate(['note' => ['required', 'string', 'max:1000']]);

        return $this->attempt(fn () => $this->complaintService->vendorDispute($this->findOwn($id), $data['note']), 'marketplace::app.complaints.flash.disputed');
    }

    /**
     * Record the reprint's courier and tracking number.
     */
    public function reprint(Request $request, int $id): RedirectResponse
    {
        $data = $request->validate([
            'courier' => ['required', 'string', 'max:100'],
            'awb' => ['required', 'string', 'max:100'],
        ]);

        return $this->attempt(
            fn () => $this->complaintService->markReprintDispatched($this->findOwn($id), $data['courier'], $data['awb']),
            'marketplace::app.complaints.flash.reprint-dispatched'
        );
    }

    /**
     * Show one of the complaint's photos.
     */
    public function photo(int $id, int $index): StreamedResponse
    {
        return $this->photoResponse($this->findOwn($id), $index);
    }

    /**
     * Find a complaint about the signed-in vendor or fail with a 404.
     */
    protected function findOwn(int $id): Complaint
    {
        return $this->complaintRepository->with(['subOrder.items', 'subOrder.order'])
            ->findOneWhere(['id' => $id, 'vendor_id' => $this->vendor()->id]) ?? abort(404);
    }
}
