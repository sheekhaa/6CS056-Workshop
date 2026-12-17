<x-layouts.app title="Register">
    <h1 class="mt-2 mb-4 text-[1.75rem] font-bold text-green-900 max-[700px]:text-[1.4rem]">Register</h1>

    <form action="{{ route('register.store') }}" method="POST">
        @csrf

        <x-form-input name="name" label="Name" />
        <x-form-input name="email" label="Email" type="email" />
        <x-form-input name="password" label="Password" type="password" />
        <x-form-input name="password_confirmation" label="Confirm Password" type="password" />

        <button type="submit" class="inline-block cursor-pointer rounded-lg border border-transparent bg-green-600 px-4 py-2 text-[.95rem] font-semibold text-white hover:bg-green-700">Register</button>
        <a href="{{ route('login') }}" class="text-green-600 underline">Already have an account?</a>
    </form>
</x-layouts.app>