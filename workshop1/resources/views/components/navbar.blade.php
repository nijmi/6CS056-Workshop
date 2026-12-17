
<nav class="border-b-2 border-teal-600 bg-white">
    <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between px-6 py-4">

        <a href="{{ url('/') }}"
           class="text-lg font-bold text-teal-700">
            Training Institute
        </a>

        <div class="flex flex-wrap items-center gap-5">

            @guest
                <a href="{{ route('login') }}"
                   class="text-sm text-gray-700 hover:text-teal-700">
                    Login
                </a>

                <a href="{{ route('register') }}"
                   class="rounded-md bg-teal-600 px-4 py-2 text-sm text-white hover:bg-teal-700">
                    Register
                </a>
            @endguest

            @auth
                <a href="{{ route('courses.index') }}"
                   class="text-sm font-medium text-gray-700 hover:text-teal-700">
                    Courses
                </a>

                <a href="{{ route('students.index') }}"
                   class="text-sm font-medium text-gray-700 hover:text-teal-700">
                    Students
                </a>

                <span class="text-sm text-gray-500">
                    Hello, {{ Auth::user()->name }}
                </span>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="rounded-md border border-red-500 px-3 py-2 text-sm text-red-600 hover:bg-red-50">
                        Logout
                    </button>
                </form>
            @endauth

        </div>
    </div>
</nav>
