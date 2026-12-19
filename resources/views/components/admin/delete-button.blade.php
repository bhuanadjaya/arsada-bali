@props(['action', 'label' => 'Hapus', 'confirm' => 'Yakin ingin menghapus data ini?'])
<form method="POST" action="{{ $action }}" onsubmit="return confirm(@js($confirm))" {{ $attributes->only('class') }}>
    @csrf
    @method('DELETE')
    <button type="submit" class="inline-flex items-center gap-1 h-11 px-4 rounded-full border border-merah-600/30 text-merah-700 text-sm font-bold hover:bg-merah-50">
        <x-icon name="trash" :size="16" /> {{ $label }}
    </button>
</form>
