<nav class="bg-gray-900 text-white px-4 py-4">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

        <a href="{{ url('/') }}"
           class="text-xl font-bold">
            Training Institute
        </a>

        <div class="flex flex-col md:flex-row items-center gap-3">

            @guest
                <a href="{{ url('/register') }}"
                   class="px-3 py-2 rounded hover:bg-gray-700">
                    Register
                </a>

                <a href="{{ route('login') }}"
                   class="px-3 py-2 rounded hover:bg-gray-700">
                    Login
                </a>
            @endguest

            @auth
                <a href="{{ route('students.index') }}"
                   class="px-3 py-2 rounded hover:bg-gray-700 {{ request()->routeIs('students.*') ? 'bg-gray-700 font-semibold' : '' }}">
                    Students
                </a>

                <a href="{{ route('courses.index') }}"
                   class="px-3 py-2 rounded hover:bg-gray-700 {{ request()->routeIs('courses.*') ? 'bg-gray-700 font-semibold' : '' }}">
                    Courses
                </a>

                <form action="{{ url('/logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                            class="px-3 py-2 rounded bg-red-600 hover:bg-red-700 text-white cursor-pointer">
                        Log Out
                    </button>
                </form>
            @endauth

        </div>
    </div>
</nav>
