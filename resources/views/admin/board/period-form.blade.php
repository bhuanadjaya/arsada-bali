@extends('layouts.admin')

@section('title', 'Periode baru')

@section('content')
    <x-admin.page-title title="Periode kepengurusan baru" />

    <form method="POST" action="{{ route('admin.board.periods.store') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @include('admin.board._period-fields')
        <div class="flex flex-wrap gap-3">
            <button type="submit" class="btn-primary">Simpan</button>
            <a href="{{ route('admin.board.periods.index') }}" class="btn-secondary">Kembali</a>
        </div>
    </form>
@endsection
