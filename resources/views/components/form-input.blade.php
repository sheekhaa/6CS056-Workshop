@props(['name', 'label', 'type' => 'text', 'value' => ''])

<div class="mb-[18px]">
    <label for="{{ $name }}" class="mb-1.5 block font-semibold">{{ $label }}</label>
    <input type="{{ $type }}" id="{{ $name }}" name="{{ $name }}"
           value="{{ old($name, $value) }}"
           class="w-full rounded-lg border border-[#b9c4b9] bg-white px-3 py-2.5 text-ink"
           {{ $attributes }}>
    @error($name)
        <p class="mt-1 text-[.875rem] text-danger">{{ $message }}</p>
    @enderror
</div>