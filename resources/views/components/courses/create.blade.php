<x-layouts.app title="Create Course">
    <h1>Create Course</h1>

    <form action="{{ route('courses.store') }}" method="POST">
        @csrf
        <x-courses.form />
        <button type="submit" class="btn">Create Course</button>
    </form>
</x-layouts.app>
