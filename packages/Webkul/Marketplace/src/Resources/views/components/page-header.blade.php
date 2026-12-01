@props(['icon', 'title', 'subtitle' => null])

<div class="page-header">
    <div class="ph-icon">
        <x-marketplace::icon :name="$icon" :size="20" />
    </div>

    <div>
        <h1>{{ $title }}</h1>

        @if ($subtitle)
            <p>{{ $subtitle }}</p>
        @endif
    </div>

    @isset($actions)
        <div class="ph-actions">{{ $actions }}</div>
    @endisset
</div>
