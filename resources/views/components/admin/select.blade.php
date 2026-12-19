@props(['name', 'label', 'options' => [], 'value' => null, 'required' => false, 'placeholder' => null])
@php $selected = (string) old($name, $value instanceof \BackedEnum ? $value->value : $value); @endphp
<div {{ $attributes->only('class') }}>
    <label for="{{ $name }}" class="field-label">{{ $label }}@if ($required) <span class="text-merah-700" aria-hidden="true">*</span>@endif</label>
    <select id="{{ $name }}" name="{{ $name }}" class="field-input" @required($required) @error($name) aria-invalid="true" @enderror>
        @if ($placeholder !== null)<option value="">{{ $placeholder }}</option>@endif
        @foreach ($options as $key => $optionLabel)
            <option value="{{ $key }}" @selected($selected === (string) $key)>{{ $optionLabel }}</option>
        @endforeach
    </select>
    @error($name)<p class="field-error">{{ $message }}</p>@enderror
</div>
