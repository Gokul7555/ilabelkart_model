<?php

namespace Webkul\Marketplace\Http\Controllers\Shop;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Webkul\Marketplace\Enums\RfqStatus;
use Webkul\Marketplace\Exceptions\ActionNotAllowed;
use Webkul\Marketplace\Http\Controllers\Concerns\ServesRfqArtwork;
use Webkul\Marketplace\Http\Controllers\Controller;
use Webkul\Marketplace\Models\Rfq;
use Webkul\Marketplace\Repositories\RfqRepository;
use Webkul\Marketplace\Services\RfqService;

class RfqController extends Controller
{
    use ServesRfqArtwork;

    /**
     * The most artwork files a buyer can attach.
     */
    public const MAX_ARTWORK = 5;

    /**
     * Create a new controller instance.
     */
    public function __construct(
        protected RfqRepository $rfqRepository,
        protected RfqService $rfqService,
    ) {}

    /**
     * List the buyer's quote requests.
     */
    public function index(Request $request): View
    {
        $status = RfqStatus::tryFrom((string) $request->query('status'))?->value;

        $customerId = auth()->guard('customer')->id();

        return view('marketplace::shop.rfqs.index', [
            'status' => $status,
            'counts' => $this->rfqRepository->statusCounts($customerId),
            'rfqs' => $this->rfqRepository->paginateFiltered($customerId, $status),
        ]);
    }

    /**
     * Show the request-a-quote form.
     */
    public function create(): View
    {
        return view('marketplace::shop.rfqs.create');
    }

    /**
     * Create the request and send it to matching vendors.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'label_type' => ['required', Rule::in(config('marketplace.label_types'))],
            'material' => ['required', Rule::in(config('marketplace.materials'))],
            'print_method' => ['nullable', Rule::in(config('marketplace.print_methods'))],
            'finish' => ['nullable', Rule::in(config('marketplace.finishes'))],
            'width_mm' => ['required', 'integer', 'min:1', 'max:2000'],
            'height_mm' => ['required', 'integer', 'min:1', 'max:2000'],
            'colors' => ['nullable', 'integer', 'min:1', 'max:64'],
            'quantity' => ['required', 'integer', 'min:100', 'max:100000000'],
            'needed_by' => ['required', 'date', 'after:today'],
            'description' => ['nullable', 'string', 'max:3000'],
            'artwork' => ['array', 'max:'.self::MAX_ARTWORK],
            'artwork.*' => ['file', 'mimes:pdf,png,jpg,jpeg,ai,eps,svg,zip', 'max:20480'],
        ]);

        $rfq = $this->rfqService->create(auth()->guard('customer')->user(), collect($data)->except('artwork')->all(), $request->file('artwork', []));

        return redirect()->route('marketplace.rfqs.show', $rfq->id)->with(
            $rfq->invites()->exists() ? 'success' : 'warning',
            trans($rfq->invites()->exists() ? 'marketplace::app.rfq.flash.created' : 'marketplace::app.rfq.flash.no-vendors', ['count' => $rfq->invites()->count()])
        );
    }

    /**
     * Show a request with the quotes to compare.
     */
    public function show(int $id): View
    {
        return view('marketplace::shop.rfqs.show', ['rfq' => $this->findOwn($id)->load(['quotes.vendor.capability', 'quotes.rfq'])]);
    }

    /**
     * Accept a quote and go to checkout.
     */
    public function accept(int $id, int $quoteId): RedirectResponse
    {
        $rfq = $this->findOwn($id);

        try {
            $this->rfqService->accept($rfq, $rfq->quotes()->findOrFail($quoteId));
        } catch (ActionNotAllowed $exception) {
            return back()->with('error', $exception->getMessage());
        }

        return redirect()->route('shop.checkout.onepage.index');
    }

    /**
     * Put the accepted quote back in the cart and go to checkout.
     */
    public function checkout(int $id): RedirectResponse
    {
        try {
            $this->rfqService->addToCart($this->findOwn($id));
        } catch (ActionNotAllowed $exception) {
            return back()->with('error', $exception->getMessage());
        }

        return redirect()->route('shop.checkout.onepage.index');
    }

    /**
     * Close a request the buyer no longer needs.
     */
    public function close(int $id): RedirectResponse
    {
        return $this->attempt(fn () => $this->rfqService->close($this->findOwn($id)), 'marketplace::app.rfq.flash.closed');
    }

    /**
     * Download an artwork file the buyer attached.
     */
    public function artwork(int $id, int $index): StreamedResponse
    {
        return $this->artworkResponse($this->findOwn($id), $index);
    }

    /**
     * Find a request of the signed-in buyer or fail with a 404.
     */
    protected function findOwn(int $id): Rfq
    {
        return $this->rfqRepository->findOneWhere([
            'id' => $id,
            'customer_id' => auth()->guard('customer')->id(),
        ]) ?? abort(404);
    }
}
