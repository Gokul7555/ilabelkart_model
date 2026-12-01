<?php

namespace Webkul\Marketplace\Repositories;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Webkul\Core\Eloquent\Repository;
use Webkul\Marketplace\Contracts\Vendor;
use Webkul\Marketplace\Enums\VendorStatus;
use Webkul\Marketplace\Enums\VendorUserRole;
use Webkul\Marketplace\Models\VendorUser;

class VendorRepository extends Repository
{
    /**
     * Specify the model class name.
     */
    public function model(): string
    {
        return Vendor::class;
    }

    /**
     * Create the vendor together with its owner account, in onboarding status.
     *
     * @param  array{company_name: string, name: string, email: string, mobile: string, password: string, gstin?: string|null}  $data
     */
    public function createWithOwner(array $data): VendorUser
    {
        return DB::transaction(function () use ($data) {
            $vendor = $this->create([
                'company_name' => $data['company_name'],
                'slug' => $this->uniqueSlug($data['company_name']),
                'gstin' => $data['gstin'] ?? null,
                'email' => $data['email'],
                'phone' => $data['mobile'],
                'status' => VendorStatus::ONBOARDING,
            ]);

            return $vendor->users()->create([
                'name' => $data['name'],
                'email' => $data['email'],
                'mobile' => $data['mobile'],
                'password' => $data['password'],
                'role' => VendorUserRole::OWNER,
            ]);
        });
    }

    /**
     * The number of vendors in each status, keyed by status value.
     *
     * @return array<string, int>
     */
    public function statusCounts(): array
    {
        return $this->model
            ->newQuery()
            ->select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->map(fn ($total) => (int) $total)
            ->all();
    }

    /**
     * Paginate vendors for the review console, oldest submission first.
     */
    public function paginateForReview(?string $status, ?string $search, int $perPage = 20): LengthAwarePaginator
    {
        return $this->model
            ->newQuery()
            ->with(['owner', 'documents', 'bankAccount'])
            ->when($status, fn ($query) => $query->where('status', $status))
            ->when($search, function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('company_name', db_grammar()->caseInsensitiveLike(), "%{$search}%")
                        ->orWhere('email', db_grammar()->caseInsensitiveLike(), "%{$search}%")
                        ->orWhere('gstin', db_grammar()->caseInsensitiveLike(), "%{$search}%");
                });
            })
            ->orderByRaw('submitted_at is null')
            ->orderBy('submitted_at')
            ->orderByDesc('id')
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * Build a slug from the company name that no other vendor uses.
     */
    protected function uniqueSlug(string $companyName): string
    {
        $base = Str::slug($companyName) ?: 'vendor';

        $slug = $base;

        for ($i = 2; $this->model->newQuery()->where('slug', $slug)->exists(); $i++) {
            $slug = "{$base}-{$i}";
        }

        return $slug;
    }
}
