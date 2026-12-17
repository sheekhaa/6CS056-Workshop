<x-layouts.app title="Login">
    <h1 class="mt-2 mb-4 text-[1.75rem] font-bold text-green-900 max-[700px]:text-[1.4rem]">Login</h1>

    <form action="{{ route('login.attempt') }}" method="POST">
        @csrf

        <x-form-input name="email" label="Email" type="email" />
        <x-form-input name="password" label="Password" type="password" />

        <button type="submit" class="inline-block cursor-pointer rounded-lg border border-transparent bg-green-600 px-4 py-2 text-[.95rem] font-semibold text-white hover:bg-green-700">Login</button>
        <a href="{{ route('register') }}" class="text-green-600 underline">Create an account</a>
    </form>
</x-layouts.app>