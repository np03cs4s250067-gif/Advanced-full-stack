<x-layouts.app title="Home">
    <h1>Training Institute</h1>

    @guest
        <p>Please register or log in to manage courses and students.</p>
    @endguest

    @auth
        <p>Welcome, {{ auth()->user()->name }}.</p>
        <p><a href="{{ route('courses.index') }}">View Courses</a></p>
        <p><a href="{{ route('students.index') }}">View Students</a></p>
    @endauth
</x-layouts.app>
