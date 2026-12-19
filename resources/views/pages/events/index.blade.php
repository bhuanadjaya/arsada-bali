@extends('layouts.app')

@section('title', 'Kegiatan & Agenda')
@section('description', 'Agenda dan kegiatan ARSADA Wilayah Provinsi Bali.')

@section('content')
    <x-page-header title="Kegiatan & Agenda" crumb="Kegiatan" />

    <div class="max-w-4xl mx-auto px-4 sm:px-6 py-14">
        @if ($events->isEmpty())
            <p class="text-tinta/60">Belum ada agenda.</p>
        @else
            <ol class="relative border-l-2 border-hijau-100 ml-3 space-y-10">
                @foreach ($events as $event)
                    <li class="pl-8 relative">
                        <span class="absolute -left-[9px] top-1.5 h-4 w-4 rounded-full {{ $event->isDone() ? 'bg-hijau-600' : 'bg-merah-600' }} ring-4 ring-kertas" aria-hidden="true"></span>
                        <p class="text-sm font-semibold text-tinta/60">
                            <time datetime="{{ $event->starts_at->toDateString() }}">{{ format_date($event->starts_at, 'j F Y') }}</time>
                            · <span class="{{ $event->isDone() ? 'text-hijau-700' : 'text-merah-700' }}">{{ $event->status->label() }}</span>
                        </p>
                        <h2 class="mt-1 font-display text-2xl"><a href="{{ route('events.show', $event) }}" class="hover:text-hijau-700">{{ $event->title }}</a></h2>
                        @if ($event->description)
                            <p class="mt-1 text-tinta/70">{{ \Illuminate\Support\Str::limit($event->description, 220) }}</p>
                        @endif
                        @if ($event->location)
                            <p class="mt-1 text-sm text-tinta/60 inline-flex items-center gap-1"><x-icon name="map-pin" :size="14" /> {{ $event->location }}</p>
                        @endif
                    </li>
                @endforeach
            </ol>
            {{ $events->links() }}
        @endif
    </div>
@endsection
