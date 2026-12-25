@props([
    'size' => 'md',
])

@php
    $dim = $size === 'lg' ? 'w-12 h-12 rounded-2xl' : 'w-10 h-10 rounded-full';
    $svgSize = $size === 'lg' ? 26 : 21;
@endphp

<div class="{{ $dim }} bg-[#0096FF] flex items-center justify-center shrink-0 relative overflow-hidden" aria-hidden="true">
    <svg width="{{ $svgSize }}" height="{{ $svgSize }}" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M16 3.5L4 9.5L16 15.5L28 9.5L16 3.5Z" fill="#000B7F"/>
        <path d="M8 13V20.5C8 23.8 11.58 26.5 16 26.5C20.42 26.5 24 23.8 24 20.5V13L16 17L8 13Z" fill="#FFFFFF" fill-opacity="0.95"/>
        <path d="M16 17.8L17.2 20.3L19.9 20.7L17.9 22.5L18.4 25.2L16 23.9L13.6 25.2L14.1 22.5L12.1 20.7L14.8 20.3L16 17.8Z" fill="#0047BB"/>
        <path d="M26 10.5V17.5" stroke="#CBF36A" stroke-width="2.2" stroke-linecap="round"/>
        <circle cx="26" cy="18.5" r="1.8" fill="#CBF36A"/>
    </svg>
</div>
