@php
    $course = $course ?? new \App\Models\Course(['is_active' => true]);
@endphp

<x-form-input name="name" label="Name" :value="$course->name" />

<x-form-textarea name="description" label="Description" :value="$course->description" />

<x-form-input name="duration" label="Duration (weeks)" type="number" min="1"
              :value="$course->duration" />

<x-form-input name="fee" label="Fee" type="number" step="0.01" min="0"
              :value="$course->fee" />

<div class="mb-[18px]">
    <label for="difficulty" class="mb-1.5 block font-semibold">Difficulty</label>
    <select id="difficulty" name="difficulty"
            class="w-full rounded-lg border border-[#b9c4b9] bg-white px-3 py-2.5 text-ink">
        @foreach(['Easy', 'Medium', 'Hard'] as $level)
            <option value="{{ $level }}" @selected(old('difficulty', $course->difficulty) === $level)>
                {{ $level }}
            </option>
        @endforeach
    </select>
    @error('difficulty')
        <p class="mt-1 text-[.875rem] text-danger">{{ $message }}</p>
    @enderror
</div>

<div class="mb-[18px] flex items-center gap-2">
    <input type="hidden" name="is_active" value="0">
    <input type="checkbox" id="is_active" name="is_active" value="1"
           class="size-[18px]"
           @checked(old('is_active', $course->is_active))>
    <label for="is_active" class="inline font-medium">Active</label>
</div>