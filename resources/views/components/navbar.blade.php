
<nav class="bg-gray-900 text-white shadow-md">
    <div class="max-w-7xl mx-auto px-4 py-4 sm:px-6 lg:px-8 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">

        <div>
            <a href="/" class="text-xl font-bold tracking-wide hover:text-blue-300 transition">
                Training Institute
            </a>
        </div>

        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:gap-6">

            @guest
                <a href="/register"
                   class="hover:text-blue-300 transition">
                    Register
                </a>

                <a href="{{ route('login') }}"
                   class="hover:text-blue-300 transition">
                    Login
                </a>
            @endguest

            @auth
                <a href="{{ route('students.index') }}"
                   class="{{ request()->routeIs('students.*') ? 'text-blue-300 font-semibold' : 'hover:text-blue-300' }} transition">
                    Students
                </a>

                <a href="{{ route('courses.index') }}"
                   class="{{ request()->routeIs('courses.*') ? 'text-blue-300 font-semibold' : 'hover:text-blue-300' }} transition">
                    Courses
                </a>

                <form action="/logout" method="POST">
                    @csrf
                    <button type="submit"
                            class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-md transition">
                        Log Out
                    </button>
                </form>
            @endauth

        </div>
    </div>
</nav>
