<x-layouts.app title="Course Details">
    <h1 class="mt-2 mb-4 text-[1.75rem] font-bold text-green-900 max-[700px]:text-[1.4rem]">Course Details</h1>

    <p class="my-4"><strong>ID:</strong> {{ $course->id }}</p>
    <p class="my-4"><strong>Name:</strong> {{ $course->name }}</p>
    <p class="my-4"><strong>Description:</strong> {{ $course->description }}</p>
    <p class="my-4"><strong>Duration:</strong> {{ $course->duration }} weeks</p>
    <p class="my-4"><strong>Fee:</strong> {{ number_format($course->fee, 2) }}</p>
    <p class="my-4"><strong>Difficulty:</strong> {{ $course->difficulty }}</p>
    <p class="my-4"><strong>Active:</strong> {{ $course->is_active ? 'Yes' : 'No' }}</p>

    <a href="{{ route('courses.edit', $course) }}" class="inline-block cursor-pointer rounded-lg border border-transparent bg-green-600 px-4 py-2 text-[.95rem] font-semibold text-white hover:bg-green-700">Edit Course</a>
    <a href="{{ route('courses.index') }}" class="text-green-600 underline">Back to Courses</a>
</x-layouts.app>