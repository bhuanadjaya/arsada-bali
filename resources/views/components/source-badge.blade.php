@props(['article'])
@if ($article->isFromHospital())
    <span {{ $attributes->class('inline-flex text-xs font-bold px-2.5 py-1 rounded-full bg-merah-50 text-merah-700') }}>{{ $article->sourceName() }}</span>
@else
    <span {{ $attributes->class('inline-flex text-xs font-bold px-2.5 py-1 rounded-full bg-hijau-50 text-hijau-800') }}>ARSADA Bali</span>
@endif
