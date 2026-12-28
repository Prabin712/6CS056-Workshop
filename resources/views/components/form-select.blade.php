
@props([
    'name',
    'label',
    'options' => [],
    'value' => '',
])

<div class="mb-4">
    <label for="{{ $name }}" class="block text-sm font-medium text-gray-700 mb-1">
        {{ $label }}
    </label>

    <select
        name="{{ $name }}"
        id="{{ $name }}"
        class="block w-full rounded-md border border-gray-300 px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none @error($name) border-red-500 @enderror"
        {{ $attributes }}
    >
        @foreach ($options as $optionValue => $optionLabel)
            <option value="{{ $optionValue }}"
                {{ old($name, $value) == $optionValue ? 'selected' : '' }}>
                {{ $optionLabel }}
            </option>
        @endforeach
    </select>

    @error($name)
        <small class="block mt-1 text-sm text-red-600">{{ $message }}</small>
    @enderror
</div>
