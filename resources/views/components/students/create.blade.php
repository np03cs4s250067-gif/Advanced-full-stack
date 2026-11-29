<x-layouts.app title="Create Student">
    <h1>Create Student</h1>

    <form action="{{ route('students.store') }}" method="POST">
        @csrf
        <x-students.form />
        <button type="submit" class="btn">Create Student</button>
    </form>
</x-layouts.app>