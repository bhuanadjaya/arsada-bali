@props(['name', 'label', 'checked' => false, 'hint' => null])
<div {{ $attributes->only('class') }}>
    <input type="hidden" name="{{ $name }}" value="0">
    <label class="inline-flex items-start gap-3 min-h-11 py-2 cursor-pointer">
        <input type="checkbox" name="{{ $name }}" value="1" class="mt-0.5 h-5 w-5 accent-hijau-700" @checked(old($name, $checked))>
        <span>
            <span class="font-semibold">{{ $label }}</span>
            @if ($hint)<span class="block text-xs text-tinta/60">{{ $hint }}</span>@endif
        </span>
    </label>
</div>
