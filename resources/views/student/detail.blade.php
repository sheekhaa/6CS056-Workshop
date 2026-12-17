<x-layouts.app title="Student Details">
    <h1 class="mt-2 mb-4 text-[1.75rem] font-bold text-green-900 max-[700px]:text-[1.4rem]">Student Details</h1>

    <p class="my-4"><strong>ID:</strong> {{ $student->id }}</p>
    <p class="my-4"><strong>Name:</strong> {{ $student->name }}</p>
    <p class="my-4"><strong>Email:</strong> {{ $student->email }}</p>
    <p class="my-4"><strong>Phone:</strong> {{ $student->phone }}</p>
    <p class="my-4"><strong>Address:</strong> {{ $student->address }}</p>
    <p class="my-4"><strong>Date of Birth:</strong> {{ $student->date_of_birth?->format('d M Y') }}</p>
    <p class="my-4"><strong>Age:</strong> {{ $student->age ?? 'Not available' }}</p>

    <a href="{{ route('students.edit', $student) }}" class="inline-block cursor-pointer rounded-lg border border-transparent bg-green-600 px-4 py-2 text-[.95rem] font-semibold text-white hover:bg-green-700">Edit Student</a>
    <a href="{{ route('students.index') }}" class="text-green-600 underline">Back to Students</a>
</x-layouts.app>