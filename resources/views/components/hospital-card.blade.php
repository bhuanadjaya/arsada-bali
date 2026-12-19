@props(['hospital'])
<article class="p-6 rounded-2xl bg-white border border-black/5 flex flex-col">
    <div class="flex items-start gap-4">
        @if ($hospital->logo_url)
            <img src="{{ $hospital->logo_url }}" alt="Logo {{ $hospital->name }}" class="h-14 w-14 shrink-0 rounded-xl object-contain bg-white border border-black/5">
        @else
            <div class="h-14 w-14 shrink-0 rounded-xl bg-hijau-50 text-hijau-800 font-bold flex items-center justify-center" aria-hidden="true">{{ $hospital->initials }}</div>
        @endif
        <div class="min-w-0">
            <h3 class="font-bold text-lg leading-snug">
                <a href="{{ route('hospitals.show', $hospital) }}" class="hover:text-hijau-700">{{ $hospital->name }}</a>
            </h3>
            <p class="text-sm text-tinta/60">{{ $hospital->region->name }}</p>
        </div>
    </div>
    <dl class="mt-5 text-sm space-y-1.5 text-tinta/75">
        <div class="flex gap-2"><dt class="w-20 shrink-0 text-tinta/60">Direktur</dt><dd>{{ $hospital->director_name ?? '[Nama Direktur]' }}</dd></div>
        <div class="flex gap-2"><dt class="w-20 shrink-0 text-tinta/60">Situs</dt><dd class="min-w-0 break-all">{{ $hospital->websiteHost() ?? '[URL situs resmi]' }}</dd></div>
    </dl>
    <div class="mt-auto pt-4">
        <div class="pt-4 border-t border-black/5 flex flex-wrap gap-x-4 text-sm font-bold">
            <a href="{{ route('hospitals.show', $hospital) }}" class="inline-flex items-center min-h-11 text-hijau-700 hover:text-hijau-900">Profil &amp; berita RS</a>
            @if ($hospital->website_url)
                <a href="{{ $hospital->website_url }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1 min-h-11 text-tinta/70 hover:text-tinta">
                    Kunjungi situs <x-icon name="external" :size="14" />
                    <span class="sr-only">(membuka tab baru)</span>
                </a>
            @endif
        </div>
    </div>
</article>
