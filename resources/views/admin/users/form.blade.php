@extends('layouts.admin')

@section('title', $user->exists ? $user->name : 'Tambah pengguna')

@section('content')
    <x-admin.page-title :title="$user->exists ? 'Ubah pengguna' : 'Tambah pengguna'" />

    <form method="POST" action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}" class="space-y-6">
        @csrf
        @if ($user->exists) @method('PUT') @endif
        <div class="p-6 rounded-2xl bg-white border border-black/5 grid gap-5 sm:grid-cols-2">
            <x-admin.input name="name" label="Nama" :value="$user->name" required />
            <x-admin.input name="email" label="Email" type="email" :value="$user->email" required autocomplete="off" />
            <x-admin.select name="role" label="Peran" :options="collect($roles)->mapWithKeys(fn ($r) => [$r->value => $r->label()])" :value="$user->role" required />
            <div></div>
            <x-admin.input name="password" label="Kata sandi" type="password" autocomplete="new-password" :required="! $user->exists" :hint="$user->exists ? 'Kosongkan bila tidak diubah. Min. 10 karakter, huruf & angka.' : 'Min. 10 karakter, huruf & angka.'" />
            <x-admin.input name="password_confirmation" label="Ulangi kata sandi" type="password" autocomplete="new-password" :required="! $user->exists" />
        </div>
        <div class="flex flex-wrap gap-3">
            <button type="submit" class="btn-primary">Simpan</button>
            <a href="{{ route('admin.users.index') }}" class="btn-secondary">Kembali</a>
        </div>
    </form>

    @if ($user->exists && $user->role === \App\Enums\UserRole::Scraper)
        <section class="mt-10 p-6 rounded-2xl bg-white border border-black/5">
            <h2 class="font-bold">Token API scraper</h2>
            <p class="mt-1 text-sm text-tinta/70">Token dengan kemampuan <code>articles:ingest</code> untuk <code>POST {{ url('/api/ingest/articles') }}</code>. Kirim sebagai header <code>Authorization: Bearer &lt;token&gt;</code>.</p>

            @if (session('plain_token'))
                <div class="mt-4 p-4 rounded-xl bg-amber-50 border border-amber-300" x-data="{ copied: false }">
                    <p class="font-bold text-amber-900">Salin token ini sekarang — tidak akan ditampilkan lagi.</p>
                    <div class="mt-2 flex flex-wrap gap-2 items-center">
                        <code id="plain-token" class="px-3 py-2 rounded-lg bg-white border border-black/10 break-all text-sm">{{ session('plain_token') }}</code>
                        <button type="button" class="btn-secondary" @click="navigator.clipboard.writeText(document.getElementById('plain-token').textContent); copied = true" x-text="copied ? 'Tersalin' : 'Salin'">Salin</button>
                    </div>
                </div>
            @endif

            <ul class="mt-4 divide-y divide-black/5 border-y border-black/5">
                @forelse ($user->tokens as $token)
                    <li class="py-3 flex flex-wrap items-center justify-between gap-2 text-sm">
                        <span><span class="font-semibold">{{ $token->name }}</span> <span class="text-tinta/60">· dibuat {{ format_date($token->created_at) }} · terakhir dipakai {{ $token->last_used_at ? format_datetime($token->last_used_at) : 'belum pernah' }}</span></span>
                        <x-admin.delete-button :action="route('admin.users.tokens.destroy', [$user, $token->id])" label="Cabut" confirm="Cabut token ini? Scraper yang memakainya akan ditolak." />
                    </li>
                @empty
                    <li class="py-3 text-sm text-tinta/60">Belum ada token.</li>
                @endforelse
            </ul>

            <form method="POST" action="{{ route('admin.users.tokens.store', $user) }}" class="mt-4 flex flex-wrap gap-3 items-end">
                @csrf
                <x-admin.input name="token_name" label="Nama token" placeholder="mis. scraper-produksi" required />
                <button type="submit" class="btn-primary">Buat token</button>
            </form>
        </section>
    @endif

    @if ($user->exists && ! $user->is(auth()->user()))
        <x-admin.delete-button :action="route('admin.users.destroy', $user)" class="mt-10" label="Hapus pengguna" />
    @endif
@endsection
