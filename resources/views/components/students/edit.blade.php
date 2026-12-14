<x-layouts.app title="Edit Student">
    <h1>Edit Student</h1>

    <form action="{{ route('students.update', $student) }}" method="POST">
        @csrf
        @method('PUT')
        <x-students.form :student="$student" />
        <button type="submit" class="btn">Update Student</button>
    </form>
</x-layouts.app>
