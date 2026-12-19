<nav class="bg-gray-900 text-white">
    <div class="mx-auto flex w-full max-w-7xl flex-col gap-3 px-4 py-4 sm:px-6 md:flex-row md:items-center md:justify-between lg:px-8">
        <a href="{{ url('/') }}" class="text-xl font-bold tracking-tight text-white hover:text-blue-300">
            Training Institute
        </a>
        <div class="flex flex-col gap-1 sm:flex-row sm:items-center sm:gap-2">
        @auth
            <a href="{{ route('courses.index') }}" class="{{ request()->routeIs('courses.*') ? 'bg-gray-700 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }} rounded-md px-3 py-2 text-sm font-medium transition-colors">
                Courses
            </a>
            <a href="{{ route('students.index') }}" class="{{ request()->routeIs('students.*') ? 'bg-gray-700 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }} rounded-md px-3 py-2 text-sm font-medium transition-colors">
                Students
            </a>
            <form method="POST" action="{{ route('logout') }}" class="inline">
                @csrf
                <button type="submit" class="w-full cursor-pointer rounded-md px-3 py-2 text-left text-sm font-medium text-gray-300 transition-colors hover:bg-gray-800 hover:text-white sm:w-auto">
                    Log Out
                </button>
            </form>
        @endauth
        @guest
            <a href="{{ route('register') }}" class="{{ request()->routeIs('register') ? 'bg-gray-700 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }} rounded-md px-3 py-2 text-sm font-medium transition-colors">
                Register
            </a>
            <a href="{{ route('login') }}" class="{{ request()->routeIs('login') ? 'bg-gray-700 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }} rounded-md px-3 py-2 text-sm font-medium transition-colors">
                Login
            </a>
        @endguest
        </div>
    </div>
</nav>