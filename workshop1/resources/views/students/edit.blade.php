<x-layouts.app title="Edit Student">
    <div class="card">
        <div class="header"><h1>Edit Student</h1><a class="btn btn-secondary" href="{{ route('students.index') }}">Back</a></div>
        <form method="POST" action="{{ route('students.update', $student) }}">
            @csrf
            @method('PUT')
            <x-students.form :student="$student" />
            <button class="btn" type="submit">Save Changes</button>
        </form>
    </div>
</x-layouts.app>
