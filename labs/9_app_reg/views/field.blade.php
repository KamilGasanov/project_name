<div>
    <label for="{{ $name }}">{{ $label }}</label>
    <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" autocomplete="{{ $autocomplete }}" required
        @if ($type !== 'password') value="{{ old($name) }}" maxlength="255" @endif
        @error($name) aria-invalid="true" aria-describedby="{{ $name }}-error" @enderror>
    @error($name)
        <p id="{{ $name }}-error" class="crud-error">{{ $message }}</p>
    @enderror
</div>
