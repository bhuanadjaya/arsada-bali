@props(['minWidth' => '760px'])
<div class="overflow-x-auto rounded-2xl border border-black/5 bg-white">
    <table class="w-full text-sm text-left" style="min-width: {{ $minWidth }}">
        @isset($head)
            <thead class="bg-hijau-50 text-hijau-900"><tr>{{ $head }}</tr></thead>
        @endisset
        <tbody class="divide-y divide-black/5">{{ $slot }}</tbody>
    </table>
</div>
