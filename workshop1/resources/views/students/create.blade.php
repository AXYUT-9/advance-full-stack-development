<x-layouts.app title="Create Student">
    <div class="card">
        <div class="header"><h1>Create Student</h1><a class="btn btn-secondary" href="{{ route('students.index') }}">Back</a></div>
        <form method="POST" action="{{ route('students.store') }}">
            @csrf
            <x-students.form />
            <button class="btn" type="submit">Create Student</button>
        </form>
    </div>
</x-layouts.app>
