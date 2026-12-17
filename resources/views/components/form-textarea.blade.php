@props(['name', 'label', 'value' => ''])

<div class="mb-[18px]">
    <label for="{{ $name }}" class="mb-1.5 block font-semibold">{{ $label }}</label>
    <textarea id="{{ $name }}" name="{{ $name }}"
              class="min-h-[100px] w-full resize-y rounded-lg border border-[#b9c4b9] bg-white px-3 py-2.5 text-ink"
              {{ $attributes }}>{{ old($name, $value) }}</textarea>
    @error($name)
        <p class="mt-1 text-[.875rem] text-danger">{{ $message }}</p>
    @enderror
</div>