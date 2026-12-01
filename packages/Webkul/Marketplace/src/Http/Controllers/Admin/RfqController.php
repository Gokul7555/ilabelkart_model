<?php

namespace Webkul\Marketplace\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Webkul\Marketplace\Enums\RfqStatus;
use Webkul\Marketplace\Http\Controllers\Concerns\ServesRfqArtwork;
use Webkul\Marketplace\Http\Controllers\Controller;
use Webkul\Marketplace\Repositories\RfqRepository;

class RfqController extends Controller
{
    use ServesRfqArtwork;

    /**
     * Create a new controller instance.
     */
    public function __construct(protected RfqRepository $rfqRepository) {}

    /**
     * Monitor every quote request.
     */
    public function index(Request $request): View
    {
        $status = RfqStatus::tryFrom((string) $request->query('status'))?->value;

        return view('marketplace::admin.rfqs.index', [
            'status' => $status,
            'counts' => $this->rfqRepository->statusCounts(),
            'rfqs' => $this->rfqRepository->paginateFiltered(null, $status),
        ]);
    }

    /**
     * Show a request with its invites and quotes.
     */
    public function view(int $id): View
    {
        return view('marketplace::admin.rfqs.view', [
            'rfq' => $this->rfqRepository->with(['customer', 'invites.vendor', 'quotes.vendor', 'quotes.rfq', 'order'])->findOrFail($id),
        ]);
    }

    /**
     * Download the buyer's artwork.
     */
    public function artwork(int $id, int $index): StreamedResponse
    {
        return $this->artworkResponse($this->rfqRepository->findOrFail($id), $index);
    }
}
