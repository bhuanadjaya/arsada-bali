@props(['title', 'subtitle' => null])
<div class="flex flex-wrap items-end justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-extrabold">{{ $title }}</h1>
        @if ($subtitle)<p class="text-sm text-tinta/60 mt-1">{{ $subtitle }}</p>@endif
    </div>
    @if ($slot->isNotEmpty())
        <div class="flex flex-wrap gap-2">{{ $slot }}</div>
    @endif
</div>
