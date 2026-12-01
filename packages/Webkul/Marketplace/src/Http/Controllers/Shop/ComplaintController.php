<?php

namespace Webkul\Marketplace\Http\Controllers\Shop;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Webkul\Marketplace\Http\Controllers\Concerns\ServesComplaintPhotos;
use Webkul\Marketplace\Http\Controllers\Controller;
use Webkul\Marketplace\Models\Complaint;
use Webkul\Marketplace\Repositories\ComplaintRepository;
use Webkul\Marketplace\Repositories\SubOrderRepository;
use Webkul\Marketplace\Services\ComplaintService;

class ComplaintController extends Controller
{
    use ServesComplaintPhotos;

    /**
     * The most photos a buyer can attach.
     */
    public const MAX_PHOTOS = 4;

    /**
     * Create a new controller instance.
     */
    public function __construct(
        protected SubOrderRepository $subOrderRepository,
        protected ComplaintRepository $complaintRepository,
        protected ComplaintService $complaintService,
    ) {}

    /**
     * Raise an issue on a delivered sub-order.
     */
    public function store(Request $request, int $id): RedirectResponse
    {
        $data = $request->validate([
            'reason' => ['required', Rule::in(Complaint::REASONS)],
            'requested_resolution' => ['required', Rule::in(Complaint::RESOLUTIONS)],
            'affected_qty' => ['required', 'integer', 'min:1'],
            'description' => ['required', 'string', 'max:2000'],
            'photos' => ['required', 'array', 'min:1', 'max:'.self::MAX_PHOTOS],
            'photos.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $subOrder = $this->subOrderRepository->findOneWhere([
            'id' => $id,
            'customer_id' => auth()->guard('customer')->id(),
        ]) ?? abort(404);

        return $this->attempt(
            fn () => $this->complaintService->raise($subOrder, collect($data)->except('photos')->all(), $request->file('photos', [])),
            'marketplace::app.complaints.flash.raised'
        );
    }

    /**
     * Show one of the buyer's own complaint photos.
     */
    public function photo(int $id, int $index): StreamedResponse
    {
        $complaint = $this->complaintRepository->findOneWhere([
            'id' => $id,
            'customer_id' => auth()->guard('customer')->id(),
        ]) ?? abort(404);

        return $this->photoResponse($complaint, $index);
    }
}
