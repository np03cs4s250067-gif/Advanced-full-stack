<x-layouts.app title="Edit Course">
    <section class="mx-auto w-full max-w-2xl rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
        <h1 class="mb-6 text-2xl font-bold tracking-tight text-gray-900">Edit Course</h1>

        <form action="{{ route('courses.update', $course) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')
            <x-courses.form :course="$course" />
            <button type="submit" class="inline-flex w-full cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 sm:w-auto">
                Update Course
            </button>
        </form>
    </section>
</x-layouts.app>
