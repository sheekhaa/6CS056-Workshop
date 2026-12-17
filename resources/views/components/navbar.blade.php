<nav class="flex flex-wrap items-center justify-between gap-2 bg-green-900 px-6 py-3.5">
    <a href="{{ url('/') }}" class="rounded-lg py-1.5 pr-3 text-[1.15rem] font-bold text-white">Training Institute</a>

    <div>
        @auth
            <a href="{{ route('courses.index') }}"
               class="ml-2 rounded-lg px-3 py-1.5 {{ request()->routeIs('courses.*') ? 'bg-green-600 text-white' : 'text-nav-text hover:bg-green-700 hover:text-white' }}">
                Courses
            </a>
            <a href="{{ route('students.index') }}"
               class="ml-2 rounded-lg px-3 py-1.5 {{ request()->routeIs('students.*') ? 'bg-green-600 text-white' : 'text-nav-text hover:bg-green-700 hover:text-white' }}">
                Students
            </a>

            <form action="{{ route('logout') }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="ml-2 cursor-pointer rounded-lg border border-[#5d7d60] bg-transparent px-3 py-1.5 text-nav-text hover:bg-green-700 hover:text-white">Log Out</button>
            </form>
        @endauth

        @guest
            <a href="{{ route('register') }}"
               class="ml-2 rounded-lg px-3 py-1.5 {{ request()->routeIs('register') ? 'bg-green-600 text-white' : 'text-nav-text hover:bg-green-700 hover:text-white' }}">
                Register
            </a>
            <a href="{{ route('login') }}"
               class="ml-2 rounded-lg px-3 py-1.5 {{ request()->routeIs('login') ? 'bg-green-600 text-white' : 'text-nav-text hover:bg-green-700 hover:text-white' }}">
                Login
            </a>
        @endguest
    </div>
</nav>