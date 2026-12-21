<nav class="bg-gray-900 text-white shadow-sm">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 py-3 flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
        <a href="{{ url('/') }}" class="text-lg font-bold tracking-tight text-white hover:text-gray-200 transition">
            Training Institute
        </a>

        <div class="flex flex-wrap items-center gap-2">
            @auth
                <a href="{{ route('students.index') }}"
                   class="px-3 py-2 rounded-md text-sm font-medium transition {{ request()->routeIs('students.*') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                    Students
                </a>
                <a href="{{ route('courses.index') }}"
                   class="px-3 py-2 rounded-md text-sm font-medium transition {{ request()->routeIs('courses.*') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                    Courses
                </a>
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit"
                            class="px-3 py-2 rounded-md text-sm font-medium text-gray-300 hover:bg-gray-800 hover:text-white cursor-pointer transition">
                        Log Out
                    </button>
                </form>
            @endauth

            @guest
                <a href="{{ route('login') }}"
                   class="px-3 py-2 rounded-md text-sm font-medium transition {{ request()->routeIs('login') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                    Login
                </a>
                <a href="{{ route('register') }}"
                   class="px-3 py-2 rounded-md text-sm font-medium transition {{ request()->routeIs('register') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                    Register
                </a>
            @endguest
        </div>
    </div>
</nav>
