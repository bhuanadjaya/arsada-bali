@props(['name', 'label', 'type' => 'text', 'value' => null, 'hint' => null, 'required' => false])
@php $id = $attributes->get('id', str_replace(['[', ']'], ['_', ''], $name)); @endphp
<div {{ $attributes->only('class') }}>
    <label for="{{ $id }}" class="field-label">{{ $label }}@if ($required) <span class="text-merah-700" aria-hidden="true">*</span>@endif</label>
    @if ($type === 'textarea')
        <textarea id="{{ $id }}" name="{{ $name }}" rows="{{ $attributes->get('rows', 4) }}" class="field-textarea" @required($required)
            @error($name) aria-invalid="true" @enderror @if ($hint) aria-describedby="{{ $id }}-hint" @endif>{{ old($name, $value) }}</textarea>
    @else
        <input id="{{ $id }}" name="{{ $name }}" type="{{ $type }}" @if ($type !== 'file' && $type !== 'password') value="{{ old($name, $value) }}" @endif class="field-input {{ $type === 'file' ? 'pt-2' : '' }}" @required($required)
            {{ $attributes->except(['class', 'id', 'rows']) }} @error($name) aria-invalid="true" @enderror @if ($hint) aria-describedby="{{ $id }}-hint" @endif>
    @endif
    @if ($hint)<p id="{{ $id }}-hint" class="mt-1 text-xs text-tinta/60">{{ $hint }}</p>@endif
    @error($name)<p class="field-error">{{ $message }}</p>@enderror
</div>
