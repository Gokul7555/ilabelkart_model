@props(['name', 'label', 'hint' => null])

<div {{ $attributes->merge(['class' => 'field']) }}>
    <label for="{{ $name }}">{{ $label }}</label>

    {{ $slot }}

    @error($name)
        <span class="err">{{ $message }}</span>
    @elseif ($hint)
        <span class="hint">{{ $hint }}</span>
    @enderror
</div>
