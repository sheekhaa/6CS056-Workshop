<x-layouts.app title="Students">
    <h1 class="mt-2 mb-4 text-[1.75rem] font-bold text-green-900 max-[700px]:text-[1.4rem]">Students</h1>
    <a href="{{ route('students.create') }}" class="inline-block cursor-pointer rounded-lg border border-transparent bg-green-600 px-4 py-2 text-[.95rem] font-semibold text-white hover:bg-green-700">Create Student</a>

    <table class="mt-4 w-full border-collapse bg-surface shadow-card max-[700px]:block max-[700px]:overflow-x-auto">
        <thead>
            <tr>
                <th class="border border-line bg-green-100 px-4 py-3 text-left text-[.85rem] font-bold tracking-[.04em] whitespace-nowrap text-green-700 uppercase [overflow-wrap:anywhere]">ID</th>
                <th class="border border-line bg-green-100 px-4 py-3 text-left text-[.85rem] font-bold tracking-[.04em] whitespace-nowrap text-green-700 uppercase [overflow-wrap:anywhere]">Name</th>
                <th class="border border-line bg-green-100 px-4 py-3 text-left text-[.85rem] font-bold tracking-[.04em] whitespace-nowrap text-green-700 uppercase [overflow-wrap:anywhere]">Email</th>
                <th class="border border-line bg-green-100 px-4 py-3 text-left text-[.85rem] font-bold tracking-[.04em] whitespace-nowrap text-green-700 uppercase [overflow-wrap:anywhere]">Phone</th>
                <th class="border border-line bg-green-100 px-4 py-3 text-left text-[.85rem] font-bold tracking-[.04em] whitespace-nowrap text-green-700 uppercase [overflow-wrap:anywhere]">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($students as $student)
                <tr class="hover:bg-[#fafcfa]">
                    <td class="border border-line px-4 py-3 text-left [overflow-wrap:anywhere]">{{ $student->id }}</td>
                    <td class="border border-line px-4 py-3 text-left [overflow-wrap:anywhere]">{{ $student->name }}</td>
                    <td class="border border-line px-4 py-3 text-left [overflow-wrap:anywhere]">{{ $student->email }}</td>
                    <td class="border border-line px-4 py-3 text-left [overflow-wrap:anywhere]">{{ $student->phone }}</td>
                    <td class="border border-line px-4 py-3 text-left whitespace-nowrap [overflow-wrap:anywhere]">
                        <a href="{{ route('students.show', $student) }}" class="text-green-600 underline">View</a>
                        <a href="{{ route('students.edit', $student) }}" class="text-green-600 underline">Edit</a>
                        <x-delete-form :action="route('students.destroy', $student)" />
                    </td>
                </tr>
            @empty
                <tr class="hover:bg-[#fafcfa]">
                    <td colspan="5" class="border border-line px-4 py-3 text-left whitespace-nowrap [overflow-wrap:anywhere]">No students found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</x-layouts.app>