<x-layouts.app title="Courses">
    <h1 class="mt-2 mb-4 text-[1.75rem] font-bold text-green-900 max-[700px]:text-[1.4rem]">Courses</h1>
    <a href="{{ route('courses.create') }}" class="inline-block cursor-pointer rounded-lg border border-transparent bg-green-600 px-4 py-2 text-[.95rem] font-semibold text-white hover:bg-green-700">Create Course</a>
    <div class="mb-[18px]">
        <label for="course-search" class="mb-1.5 block font-semibold">Search Courses</label>
        <input
            type="search"
            id="course-search"
            placeholder="Search by course name..."
            class="w-full rounded-lg border border-[#b9c4b9] bg-white px-3 py-2.5 text-ink"
        >
    </div>
    <table class="mt-4 w-full border-collapse bg-surface shadow-card max-[700px]:block max-[700px]:overflow-x-auto">
        <thead>
            <tr>
                <th class="border border-line bg-green-100 px-4 py-3 text-left text-[.85rem] font-bold tracking-[.04em] whitespace-nowrap text-green-700 uppercase [overflow-wrap:anywhere]">ID</th>
                <th class="border border-line bg-green-100 px-4 py-3 text-left text-[.85rem] font-bold tracking-[.04em] whitespace-nowrap text-green-700 uppercase [overflow-wrap:anywhere]">Name</th>
                <th class="border border-line bg-green-100 px-4 py-3 text-left text-[.85rem] font-bold tracking-[.04em] whitespace-nowrap text-green-700 uppercase [overflow-wrap:anywhere]">Duration</th>
                <th class="border border-line bg-green-100 px-4 py-3 text-left text-[.85rem] font-bold tracking-[.04em] whitespace-nowrap text-green-700 uppercase [overflow-wrap:anywhere]">Fee</th>
                <th class="border border-line bg-green-100 px-4 py-3 text-left text-[.85rem] font-bold tracking-[.04em] whitespace-nowrap text-green-700 uppercase [overflow-wrap:anywhere]">Difficulty</th>
                <th class="border border-line bg-green-100 px-4 py-3 text-left text-[.85rem] font-bold tracking-[.04em] whitespace-nowrap text-green-700 uppercase [overflow-wrap:anywhere]">Active</th>
                <th class="border border-line bg-green-100 px-4 py-3 text-left text-[.85rem] font-bold tracking-[.04em] whitespace-nowrap text-green-700 uppercase [overflow-wrap:anywhere]">Actions</th>
            </tr>
        </thead>
        <tbody id="course-results">
            @forelse($courses as $course)
                <tr class="hover:bg-[#fafcfa]">
                    <td class="border border-line px-4 py-3 text-left [overflow-wrap:anywhere]">{{ $course->id }}</td>
                    <td class="border border-line px-4 py-3 text-left [overflow-wrap:anywhere]">{{ $course->name }}</td>
                    <td class="border border-line px-4 py-3 text-left [overflow-wrap:anywhere]">{{ $course->duration }} weeks</td>
                    <td class="border border-line px-4 py-3 text-left [overflow-wrap:anywhere]">{{ number_format($course->fee, 2) }}</td>
                    <td class="border border-line px-4 py-3 text-left [overflow-wrap:anywhere]">{{ $course->difficulty }}</td>
                    <td class="border border-line px-4 py-3 text-left [overflow-wrap:anywhere]">{{ $course->is_active ? 'Yes' : 'No' }}</td>
                    <td class="border border-line px-4 py-3 text-left whitespace-nowrap [overflow-wrap:anywhere]">
                        <a href="{{ route('courses.show', $course) }}" class="text-green-600 underline">View</a>
                        <a href="{{ route('courses.edit', $course) }}" class="text-green-600 underline">Edit</a>
                        <x-delete-form :action="route('courses.destroy', $course)" />
                    </td>
                </tr>
            @empty
                <tr class="hover:bg-[#fafcfa]">
                    <td colspan="7" class="border border-line px-4 py-3 text-left whitespace-nowrap [overflow-wrap:anywhere]">No courses found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</x-layouts.app>