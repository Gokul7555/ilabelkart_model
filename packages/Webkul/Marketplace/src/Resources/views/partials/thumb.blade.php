@php($url = $product->photoUrls()[0] ?? null)

@if ($url)
    <img src="{{ $url }}" alt="" class="thumb">
@else
    <div class="thumb thumb-empty"><x-marketplace::icon name="catalog" :size="16" /></div>
@endif
