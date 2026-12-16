{{--
    One place for every button style.
    <x-button type="submit">Save</x-button>                         primary <button>
    <x-button :href="route('courses.index')" variant="secondary">   secondary link styled as a button
    variant: primary | secondary | danger      size: md | sm
--}}
@props(['variant' => 'primary', 'size' => 'md', 'href' => null])

@php
    $base = 'inline-flex items-center justify-center gap-2 rounded-md font-medium whitespace-nowrap '
          . 'transition-colors cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 '
          . 'disabled:cursor-not-allowed disabled:opacity-50';

    $sizes = [
        'md' => 'px-4 py-2 text-sm',
        'sm' => 'px-3 py-1.5 text-xs',
    ];

    $variants = [
        'primary'   => 'bg-blue-600 text-white shadow-sm hover:bg-blue-700 focus-visible:ring-blue-500',
        'secondary' => 'border border-gray-300 bg-white text-gray-700 shadow-sm hover:bg-gray-100 focus-visible:ring-gray-400',
        'danger'    => 'bg-red-600 text-white shadow-sm hover:bg-red-700 focus-visible:ring-red-500',
    ];

    $classes = $base.' '.$sizes[$size].' '.$variants[$variant];
@endphp

@if($href)
    <a href="{{ $href }}" {{ $attributes->class($classes) }}>{{ $slot }}</a>
@else
    <button {{ $attributes->merge(['type' => 'button'])->class($classes) }}>{{ $slot }}</button>
@endif
