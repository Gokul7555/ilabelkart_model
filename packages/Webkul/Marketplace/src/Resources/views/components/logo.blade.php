@props(['size' => 21])

<span {{ $attributes->merge(['class' => 'logo']) }} style="font-size: {{ $size }}px">ilabel<span class="accent">kart</span></span>
