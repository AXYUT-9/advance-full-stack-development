@props(['name', 'label', 'value' => null])

<div class="field">
    <label for="{{ $name }}">{{ $label }}</label>
    <textarea id="{{ $name }}" name="{{ $name }}" {{ $attributes }}>{{ old($name, $value) }}</textarea>
    @error($name)
        <span class="field-error">{{ $message }}</span>
    @enderror
</div>
