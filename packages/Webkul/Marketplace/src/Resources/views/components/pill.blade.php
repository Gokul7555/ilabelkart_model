@props(['tone' => 'grey'])

<span {{ $attributes->merge(['class' => 'pill '.$tone]) }}>{{ $slot }}</span>
