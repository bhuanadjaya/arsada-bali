@extends('layouts.admin')

@section('title', 'Berita RS')

@section('content')
    <x-admin.page-title title="Berita RS (hasil scraping)" subtitle="Artikel masuk lewat API ingest dari scraper. Tinjau sebelum terbit.">
        @foreach (\App\Enums\ArticleStatus::cases() as $tab)
            @php $on = $status === $tab; @endphp
            <a href="{{ route('admin.hospital-articles.index', array_filter(['status' => $tab->value, 'rs' => $activeHospital?->id])) }}"
               class="h-11 px-4 rounded-full text-sm font-semibold inline-flex items-center {{ $on ? 'bg-hijau-800 text-white' : 'bg-white border border-black/10 hover:border-hijau-600' }}" @if ($on) aria-current="page" @endif>
                {{ $tab->label() }} · {{ $counts[$tab->value] ?? 0 }}
            </a>
        @endforeach
    </x-admin.page-title>

    <form method="GET" class="mb-6 flex flex-wrap gap-2 items-center">
        <input type="hidden" name="status" value="{{ $status->value }}">
        <label for="rs" class="sr-only">Filter rumah sakit</label>
        <select id="rs" name="rs" class="field-input mt-0 rounded-full max-w-xs">
            <option value="">Semua RS</option>
            @foreach ($hospitals as $hospital)
                <option value="{{ $hospital->id }}" @selected($activeHospital?->is($hospital))>{{ $hospital->name }}</option>
            @endforeach
        </select>
        <button class="btn-secondary">Terapkan</button>
    </form>

    <form method="POST" action="{{ route('admin.hospital-articles.moderate') }}" x-data="{ selected: [], all: {{ $articles->pluck('id')->toJson() }} }">
        @csrf
        <div class="mb-3 flex flex-wrap items-center gap-2">
            <span class="text-sm text-tinta/60 mr-2" x-text="selected.length + ' dipilih'">0 dipilih</span>
            @if ($status !== \App\Enums\ArticleStatus::Published)
                <button type="submit" name="action" value="publish" class="h-11 px-4 rounded-full bg-hijau-800 text-white text-sm font-bold hover:bg-hijau-900 disabled:opacity-40" :disabled="selected.length === 0">Terbitkan</button>
            @endif
            @if ($status !== \App\Enums\ArticleStatus::Rejected)
                <button type="submit" name="action" value="reject" class="h-11 px-4 rounded-full border border-black/15 bg-white text-sm font-bold hover:border-merah-600 disabled:opacity-40" :disabled="selected.length === 0">Tolak</button>
            @endif
            @if ($status !== \App\Enums\ArticleStatus::Pending)
                <button type="submit" name="action" value="pending" class="h-11 px-4 rounded-full border border-black/15 bg-white text-sm font-bold hover:border-hijau-600 disabled:opacity-40" :disabled="selected.length === 0">Kembalikan ke antrean</button>
            @endif
        </div>

        <x-admin.table>
            <x-slot:head>
                <th class="p-4 w-12">
                    <label class="inline-flex h-11 w-11 items-center justify-center -m-3 cursor-pointer">
                        <span class="sr-only">Pilih semua</span>
                        <input type="checkbox" class="h-5 w-5 accent-hijau-700" @change="selected = $event.target.checked ? [...all] : []" :checked="all.length && selected.length === all.length">
                    </label>
                </th>
                <th class="p-4">Judul</th><th class="p-4">Sumber</th><th class="p-4">Terbit di sumber</th><th class="p-4">Diambil</th><th class="p-4">Status</th><th class="p-4"><span class="sr-only">Aksi</span></th>
            </x-slot:head>
            @forelse ($articles as $article)
                <tr>
                    <td class="p-4">
                        <label class="inline-flex h-11 w-11 items-center justify-center -m-3 cursor-pointer">
                            <span class="sr-only">Pilih {{ $article->title }}</span>
                            <input type="checkbox" name="ids[]" value="{{ $article->id }}" x-model.number="selected" class="h-5 w-5 accent-hijau-700">
                        </label>
                    </td>
                    <td class="p-4 font-semibold max-w-[280px]"><a href="{{ route('admin.hospital-articles.show', $article) }}" class="hover:text-hijau-700">{{ $article->title }}</a></td>
                    <td class="p-4">{{ $article->hospital?->name }}</td>
                    <td class="p-4 whitespace-nowrap">{{ format_date($article->source_published_at) ?: '—' }}</td>
                    <td class="p-4 whitespace-nowrap">{{ format_datetime($article->ingested_at) }}</td>
                    <td class="p-4"><span class="text-xs font-bold px-2.5 py-1 rounded-full {{ $article->status->badgeClasses() }}">{{ $article->status->label() }}</span></td>
                    <td class="p-4 whitespace-nowrap">
                        <a href="{{ route('admin.hospital-articles.show', $article) }}" class="inline-flex items-center gap-1 h-11 px-3 font-bold text-hijau-700 hover:text-hijau-900"><x-icon name="eye" :size="16" /> Tinjau</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="p-6 text-tinta/60">Tidak ada berita dengan status ini.</td></tr>
            @endforelse
        </x-admin.table>
    </form>
    {{ $articles->links() }}

    <div class="mt-6 grid gap-4 sm:grid-cols-3">
        <div class="p-5 rounded-xl bg-white border border-black/5"><p class="text-sm text-tinta/60">Ingest terakhir</p><p class="font-bold mt-1">{{ $lastIngestedAt ? format_datetime(\Illuminate\Support\Carbon::parse($lastIngestedAt)) : 'Belum pernah' }}</p></div>
        <div class="p-5 rounded-xl bg-white border border-black/5"><p class="text-sm text-tinta/60">Sumber aktif</p><p class="font-bold mt-1">{{ $activeSources }} dari {{ $hospitalCount }} RS</p></div>
        <div class="p-5 rounded-xl bg-white border border-black/5"><p class="text-sm text-tinta/60">Mode terbit</p><p class="font-bold mt-1">{{ config('arsada.ingest.auto_publish') ? 'Terbit otomatis' : 'Moderasi manual' }}</p></div>
    </div>
@endsection
