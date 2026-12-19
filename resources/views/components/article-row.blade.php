@props(['article'])
<a href="{{ route('articles.show', $article) }}" class="group flex flex-col sm:flex-row gap-5 p-4 rounded-2xl bg-white border border-black/5 hover:shadow-md focus-visible:outline-2 focus-visible:outline-hijau-600">
    <x-cover :url="$article->cover_url" :alt="$article->title" :tone="$article->isFromHospital() ? 'merah' : 'hijau'" class="sm:w-56 shrink-0 aspect-[16/10] rounded-xl" />
    <div class="min-w-0">
        <x-source-badge :article="$article" />
        <span class="ml-2 text-xs text-tinta/60">{{ $article->category?->name }}</span>
        <h3 class="mt-2 font-bold text-xl leading-snug group-hover:text-hijau-700">{{ $article->title }}</h3>
        @if ($summary = $article->summary())
            <p class="mt-2 text-tinta/70 text-sm">{{ $summary }}</p>
        @endif
        <p class="mt-3 text-xs text-tinta/60">
            {{ format_date($article->displayDate()) }}@if ($article->isExcerptOnly()) · <span class="underline">baca di situs asal</span> <x-icon name="external" :size="12" class="inline" />@endif
        </p>
    </div>
</a>
