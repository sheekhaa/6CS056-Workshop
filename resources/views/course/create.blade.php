<x-layouts.app title="Create Course">
    <h1 class="mt-2 mb-4 text-[1.75rem] font-bold text-green-900 max-[700px]:text-[1.4rem]">Create Course</h1>

    <form action="{{ route('courses.store') }}" method="POST">
        @csrf

        @include('course._form')

        <button type="submit" class="inline-block cursor-pointer rounded-lg border border-transparent bg-green-600 px-4 py-2 text-[.95rem] font-semibold text-white hover:bg-green-700">Create Course</button>
        <a href="{{ route('courses.index') }}" class="text-green-600 underline">Cancel</a>
    </form>
</x-layouts.app>