@props(['article'])
<a href="{{ route('articles.show', $article) }}" {{ $attributes->class('group block rounded-2xl bg-white border border-black/5 overflow-hidden hover:shadow-md focus-visible:outline-2 focus-visible:outline-hijau-600') }}>
    <x-cover :url="$article->cover_url" :alt="$article->title" :tone="$article->isFromHospital() ? 'merah' : 'hijau'" class="aspect-[16/10] w-full" />
    <div class="p-5">
        <x-source-badge :article="$article" />
        <h3 class="mt-3 font-bold text-lg leading-snug group-hover:text-hijau-700">{{ $article->title }}</h3>
        <p class="mt-2 text-sm text-tinta/60">
            {{ format_date($article->displayDate()) }}@if ($article->isExcerptOnly()) · ringkasan dari situs RS @endif
        </p>
    </div>
</a>
