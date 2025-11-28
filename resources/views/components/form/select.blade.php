@props(['name', 'label', 'options' => []])

<div class="row mb-3 align-items-center">
    <label class="col-sm-2 col-form-label" for="{{ $name }}">{{ $label }}</label>

    <div class="col-sm-10">
        <select id="{{ $name }}" name="{{ $name }}" class="form-select @error($name) is-invalid @enderror">
            <option value="">Pilih {{ $label }}</option>

            @foreach ($options as $key => $value)
                <option value="{{ $key }}" @selected(old($name) == $key)>
                    {{ $value }}
                </option>
            @endforeach
        </select>

        @error($name)
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>
</div>
