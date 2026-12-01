<?php

namespace Webkul\Marketplace\Http\Controllers\Vendor;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Webkul\Marketplace\Http\Controllers\Concerns\ServesRfqArtwork;
use Webkul\Marketplace\Http\Controllers\Controller;
use Webkul\Marketplace\Models\RfqInvite;
use Webkul\Marketplace\Repositories\RfqInviteRepository;
use Webkul\Marketplace\Services\RfqService;

class RfqController extends Controller
{
    use ServesRfqArtwork;

    /**
     * Create a new controller instance.
     */
    public function __construct(
        protected RfqInviteRepository $rfqInviteRepository,
        protected RfqService $rfqService,
    ) {}

    /**
     * List the quote requests the vendor was invited to.
     */
    public function index(Request $request): View
    {
        $filter = in_array($request->query('filter'), RfqInviteRepository::FILTERS, true) ? $request->query('filter') : 'to-answer';

        return view('marketplace::vendor.rfqs.index', [
            'filter' => $filter,
            'counts' => collect(RfqInviteRepository::FILTERS)->mapWithKeys(fn ($key) => [$key => $this->rfqInviteRepository->paginateForVendor($this->vendor()->id, $key, 1)->total()])->all(),
            'invites' => $this->rfqInviteRepository->paginateForVendor($this->vendor()->id, $filter),
        ]);
    }

    /**
     * Show a request with the vendor's quote form.
     */
    public function show(int $id): View
    {
        $invite = $this->findOwn($id);

        return view('marketplace::vendor.rfqs.show', [
            'invite' => $invite,
            'rfq' => $invite->rfq,
            'quote' => $invite->rfq->quotes()->where('vendor_id', $this->vendor()->id)->first(),
        ]);
    }

    /**
     * Send or update the vendor's quote.
     */
    public function quote(Request $request, int $id): RedirectResponse
    {
        $data = $request->validate([
            'unit_price' => ['required', 'numeric', 'min:0.0001', 'max:1000000'],
            'lead_time_days' => ['required', 'integer', 'min:1', 'max:365'],
            'valid_days' => ['required', 'integer', 'min:1', 'max:60'],
            'note' => ['nullable', 'string', 'max:1000'],
        ]);

        $invite = $this->findOwn($id);

        return $this->attempt(fn () => $this->rfqService->submitQuote($invite->rfq, $this->vendor(), $data), 'marketplace::app.rfq.flash.quoted');
    }

    /**
     * Pass on the request.
     */
    public function pass(Request $request, int $id): RedirectResponse
    {
        $data = $request->validate(['reason' => ['nullable', 'string', 'max:500']]);

        $invite = $this->findOwn($id);

        return $this->attempt(fn () => $this->rfqService->pass($invite->rfq, $this->vendor(), $data['reason'] ?? null), 'marketplace::app.rfq.flash.passed');
    }

    /**
     * Download the buyer's artwork.
     */
    public function artwork(int $id, int $index): StreamedResponse
    {
        return $this->artworkResponse($this->findOwn($id)->rfq, $index);
    }

    /**
     * Find the vendor's invite by the request id or fail with a 404.
     */
    protected function findOwn(int $rfqId): RfqInvite
    {
        return $this->rfqInviteRepository->with('rfq')->findOneWhere([
            'rfq_id' => $rfqId,
            'vendor_id' => $this->vendor()->id,
        ]) ?? abort(404);
    }
}
