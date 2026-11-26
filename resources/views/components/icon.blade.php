@props(['name' => 'dot'])
<svg {{ $attributes->merge(['class' => 'i']) }} viewBox="0 0 24 24" aria-hidden="true">{!! config('bvinfy.icons.' . $name, config('bvinfy.icons.dot')) !!}</svg>
