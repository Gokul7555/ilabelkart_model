<?php

namespace Webkul\Marketplace\Repositories;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Webkul\Core\Eloquent\Repository;
use Webkul\Marketplace\Contracts\VendorProduct;
use Webkul\Marketplace\Enums\ProductStatus;
use Webkul\Marketplace\Models\VendorProduct as VendorProductModel;

class VendorProductRepository extends Repository
{
    /**
     * Specify the model class name.
     */
    public function model(): string
    {
        return VendorProduct::class;
    }

    /**
     * The number of products in each status, keyed by status value, optionally for one vendor.
     *
     * @return array<string, int>
     */
    public function statusCounts(?int $vendorId = null): array
    {
        return $this->model
            ->newQuery()
            ->where('source', VendorProductModel::SOURCE_CATALOG)
            ->when($vendorId, fn ($query) => $query->where('vendor_id', $vendorId))
            ->select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->map(fn ($total) => (int) $total)
            ->all();
    }

    /**
     * Paginate products, optionally narrowed to a vendor, a status and a search term.
     */
    public function paginateFiltered(?int $vendorId, ?string $status, ?string $search, int $perPage = 20): LengthAwarePaginator
    {
        return $this->model
            ->newQuery()
            ->with(['vendor', 'category'])
            ->where('source', VendorProductModel::SOURCE_CATALOG)
            ->when($vendorId, fn ($query) => $query->where('vendor_id', $vendorId))
            ->when($status, fn ($query) => $query->where('status', $status))
            ->when($search, function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', db_grammar()->caseInsensitiveLike(), "%{$search}%")
                        ->orWhere('sku', db_grammar()->caseInsensitiveLike(), "%{$search}%");
                });
            })
            ->orderByRaw('submitted_at is null')
            ->orderBy('submitted_at')
            ->orderByDesc('id')
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * Live products of the vendor that need the given certificate type.
     */
    public function requiringCertificate(int $vendorId, string $certificateType): Collection
    {
        return $this->model
            ->newQuery()
            ->where('vendor_id', $vendorId)
            ->where('required_certificate', $certificateType)
            ->whereNotNull('product_id')
            ->get();
    }

    /**
     * Listings where the given column is set.
     */
    public function findWhereNotNull(string $column): Collection
    {
        return $this->model->newQuery()->whereNotNull($column)->get();
    }

    /**
     * Published products at or below their reorder level whose vendor has not been alerted yet.
     */
    public function dueForLowStockAlert(): Collection
    {
        return $this->model
            ->newQuery()
            ->with('vendor.owner')
            ->where('status', ProductStatus::LIVE->value)
            ->where('source', VendorProductModel::SOURCE_CATALOG)
            ->whereNull('low_stock_notified_at')
            ->whereColumn('stock', '<=', 'reorder_level')
            ->get();
    }
}
