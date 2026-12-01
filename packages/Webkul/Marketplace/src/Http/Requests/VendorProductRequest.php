<?php

namespace Webkul\Marketplace\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;
use Webkul\Marketplace\Enums\CertificateType;

class VendorProductRequest extends FormRequest
{
    /**
     * The most photos a listing may carry.
     */
    public const MAX_PHOTOS = 6;

    /**
     * The most price tiers a listing may carry.
     */
    public const MAX_TIERS = 5;

    /**
     * Only signed-in vendors reach this request, through the vendor middleware.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Drop empty tier rows and normalise the SKU before validation.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'sku' => strtoupper(trim((string) $this->input('sku'))),
            'tiers' => array_values(array_filter(
                (array) $this->input('tiers', []),
                fn ($tier) => filled($tier['qty'] ?? null) || filled($tier['price'] ?? null)
            )),
        ]);
    }

    /**
     * The validation rules for a listing.
     */
    public function rules(): array
    {
        $vendorId = auth()->guard('vendor')->user()->vendor_id;

        return [
            'action' => ['required', Rule::in(['draft', 'submit'])],
            'name' => ['required', 'string', 'max:191'],
            'sku' => [
                'required',
                'max:64',
                'regex:/^[A-Z0-9][A-Z0-9-]*$/',
                Rule::unique('marketplace_vendor_products', 'sku')->where('vendor_id', $vendorId)->ignore($this->route('id')),
            ],
            'category_id' => ['nullable', 'exists:categories,id'],
            'label_type' => ['required', Rule::in(config('marketplace.label_types'))],
            'material' => ['required', Rule::in(config('marketplace.materials'))],
            'size' => ['required', 'string', 'max:100'],
            'finish' => ['nullable', Rule::in(config('marketplace.finishes'))],
            'description' => ['nullable', 'string', 'max:5000'],
            'moq' => ['required', 'integer', 'min:1', 'max:100000000'],
            'tiers' => ['required', 'array', 'min:1', 'max:'.self::MAX_TIERS],
            'tiers.*.qty' => ['required', 'integer', 'min:1'],
            'tiers.*.price' => ['required', 'numeric', 'min:0.01', 'max:1000000'],
            'stock' => ['sometimes', 'required', 'integer', 'min:0'],
            'reorder_level' => ['required', 'integer', 'min:0'],
            'lead_time_days' => ['required', 'integer', 'min:1', 'max:365'],
            'required_certificate' => ['nullable', Rule::enum(CertificateType::class)],
            'photos' => ['array', 'max:'.self::MAX_PHOTOS],
            'photos.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'remove_photos' => ['array'],
            'remove_photos.*' => ['string'],
        ];
    }

    /**
     * Check the tiers start at the MOQ, rise in quantity and never rise in price.
     *
     * @return array<int, callable>
     */
    public function after(): array
    {
        return [
            function (Validator $validator) {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                $tiers = collect($this->input('tiers'))->map(fn ($tier) => [
                    'qty' => (int) $tier['qty'],
                    'price' => (float) $tier['price'],
                ]);

                if ($tiers->pluck('qty')->min() !== (int) $this->input('moq')) {
                    $validator->errors()->add('tiers', trans('marketplace::app.vendor.catalog.errors.tier-moq'));

                    return;
                }

                $sorted = $tiers->sortBy('qty')->values();

                foreach ($sorted as $index => $tier) {
                    $previous = $sorted[$index - 1] ?? null;

                    if (! $previous) {
                        continue;
                    }

                    if ($tier['qty'] === $previous['qty']) {
                        $validator->errors()->add('tiers', trans('marketplace::app.vendor.catalog.errors.tier-duplicate'));

                        return;
                    }

                    if ($tier['price'] > $previous['price']) {
                        $validator->errors()->add('tiers', trans('marketplace::app.vendor.catalog.errors.tier-price'));

                        return;
                    }
                }
            },
        ];
    }
}
