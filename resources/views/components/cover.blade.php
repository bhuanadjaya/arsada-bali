@props(['url' => null, 'alt' => '', 'tone' => 'hijau', 'label' => null])
@if ($url)
    <img src="{{ $url }}" alt="{{ $alt }}" loading="lazy" decoding="async" referrerpolicy="no-referrer" {{ $attributes->class('object-cover bg-hijau-50') }}>
@else
    <div {{ $attributes->class(['thumb flex items-end p-4', 'bg-merah-50' => $tone === 'merah', 'bg-hijau-50' => $tone !== 'merah']) }} aria-hidden="true">
        @if ($label)<span class="text-xs text-tinta/60">{{ $label }}</span>@endif
    </div>
@endif
