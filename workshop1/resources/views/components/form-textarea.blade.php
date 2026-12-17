
@props(['name', 'label', 'value' => ''])

<div class="space-y-2">

    <label for="{{ $name }}" class="block text-sm font-medium text-gray-700">
        {{ $label }}
    </label>

    <textarea
        id="{{ $name }}"
        name="{{ $name }}"
        {{ $attributes->merge([
            'class' => 'w-full min-h-32 rounded-md border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 outline-none focus:border-teal-600 focus:ring-2 focus:ring-teal-100'
        ]) }}
    >{{ old($name, $value) }}</textarea>

    @error($name)
        <p class="text-sm text-red-600">{{ $message }}</p>
    @enderror

</div>
