<?php

namespace Webkul\Marketplace\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Webkul\Marketplace\Enums\ComplaintStatus;
use Webkul\Marketplace\Http\Controllers\Concerns\ServesComplaintPhotos;
use Webkul\Marketplace\Http\Controllers\Controller;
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
     * List complaints, the disputed ones first.
     */
    public function index(Request $request): View
    {
        $status = ComplaintStatus::tryFrom((string) $request->query('status', ComplaintStatus::DISPUTED->value))?->value;

        return view('marketplace::admin.complaints.index', [
            'status' => $status,
            'counts' => $this->complaintRepository->statusCounts(),
            'complaints' => $this->complaintRepository->paginateFiltered(null, $status),
        ]);
    }

    /**
     * Show both sides of a complaint and the decision form.
     */
    public function view(int $id): View
    {
        $complaint = $this->complaintRepository->with(['subOrder.items', 'subOrder.order', 'vendor', 'decidedBy'])->findOrFail($id);

        return view('marketplace::admin.complaints.view', [
            'complaint' => $complaint,
            'suggestedRefund' => $this->complaintService->suggestedRefund($complaint),
            'maxRefund' => $this->complaintService->maxRefund($complaint),
        ]);
    }

    /**
     * Decide the complaint: refund, reprint or reject.
     */
    public function decide(Request $request, int $id): RedirectResponse
    {
        $data = $request->validate([
            'decision' => ['required', Rule::in(['refund', 'reprint', 'reject'])],
            'amount' => ['required_if:decision,refund', 'nullable', 'numeric', 'min:0.01'],
            'note' => ['required', 'string', 'max:1000'],
        ]);

        return $this->attempt(
            fn () => $this->complaintService->adminDecide(
                $this->complaintRepository->findOrFail($id),
                $data['decision'],
                filled($data['amount'] ?? null) ? (float) $data['amount'] : null,
                $data['note'],
                auth()->guard('admin')->id()
            ),
            'marketplace::app.complaints.flash.decided'
        );
    }

    /**
     * Record that a refund was paid outside the order, for a buyer who had not paid online.
     */
    public function markRefunded(int $id): RedirectResponse
    {
        return $this->attempt(fn () => $this->complaintService->markRefundedManually($this->complaintRepository->findOrFail($id)), 'marketplace::app.complaints.flash.refunded');
    }

    /**
     * Show one of the complaint's photos.
     */
    public function photo(int $id, int $index): StreamedResponse
    {
        return $this->photoResponse($this->complaintRepository->findOrFail($id), $index);
    }
}
