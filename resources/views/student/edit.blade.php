<x-layouts.app title="Edit Student">
    <h1 class="mt-2 mb-4 text-[1.75rem] font-bold text-green-900 max-[700px]:text-[1.4rem]">Edit Student</h1>

    <form action="{{ route('students.update', $student) }}" method="POST">
        @csrf
        @method('PUT')

        <x-students.form :student="$student" />

        <button type="submit" class="inline-block cursor-pointer rounded-lg border border-transparent bg-green-600 px-4 py-2 text-[.95rem] font-semibold text-white hover:bg-green-700">Update Student</button>
        <a href="{{ route('students.show', $student) }}" class="text-green-600 underline">Cancel</a>
    </form>
</x-layouts.app>