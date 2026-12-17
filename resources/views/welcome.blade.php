<x-layouts.app title="Home">
    <h1 class="mt-2 mb-4 text-[1.75rem] font-bold text-green-900 max-[700px]:text-[1.4rem]">Training Institute</h1>

    @auth
        <p class="my-4">Welcome, {{ auth()->user()->name }}.</p>
        <a href="{{ route('courses.index') }}" class="inline-block cursor-pointer rounded-lg border border-transparent bg-green-600 px-4 py-2 text-[.95rem] font-semibold text-white hover:bg-green-700">My Courses</a>
    @else
        <p class="my-4">Please log in or register to manage courses and students.</p>
        <a href="{{ route('login') }}" class="inline-block cursor-pointer rounded-lg border border-transparent bg-green-600 px-4 py-2 text-[.95rem] font-semibold text-white hover:bg-green-700">Login</a>
        <a href="{{ route('register') }}" class="inline-block cursor-pointer rounded-lg border border-transparent bg-green-600 px-4 py-2 text-[.95rem] font-semibold text-white hover:bg-green-700">Register</a>
    @endauth
</x-layouts.app>