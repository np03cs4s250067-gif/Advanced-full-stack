<x-layouts.app title="Home">
    <section class="mx-auto w-full max-w-3xl rounded-lg border border-gray-200 bg-white p-6 shadow-sm sm:p-10">
        <h1 class="text-3xl font-bold tracking-tight text-gray-900">Training Institute</h1>

        @guest
            <p class="mt-3 text-gray-600">Please register or log in to manage courses and students.</p>
        @endguest

        @auth
            <p class="mt-3 text-gray-600">Welcome, {{ auth()->user()->name }}.</p>
            <div class="mt-6 flex flex-col gap-3 sm:flex-row">
                <a href="{{ route('courses.index') }}" class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-blue-700">
                    View Courses
                </a>
                <a href="{{ route('students.index') }}" class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 transition-colors hover:bg-gray-50">
                    View Students
                </a>
            </div>
        @endauth
    </section>
</x-layouts.app>
