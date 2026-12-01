@php
    $messages = collect(['success' => 'check', 'error' => 'alert', 'warning' => 'alert', 'info' => 'info'])
        ->filter(fn ($icon, $type) => session()->has($type));
@endphp

@if ($messages->isNotEmpty() || $errors->any())
    <div class="flash-stack" role="status">
        @foreach ($messages as $type => $icon)
            <div class="banner {{ $type === 'error' ? 'danger' : $type }}">
                <x-marketplace::icon :name="$icon" class="b-icon" />

                <div>{{ session($type) }}</div>
            </div>
        @endforeach

        @if ($errors->any())
            <div class="banner danger">
                <x-marketplace::icon name="alert" class="b-icon" />

                <ul class="err-list">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>
@endif
