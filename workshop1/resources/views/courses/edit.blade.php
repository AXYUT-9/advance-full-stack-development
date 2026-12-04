<x-layouts.app title="Edit Course">
    <div class="card">
        <div class="header"><h1>Edit Course</h1><a class="btn btn-secondary" href="{{ route('courses.index') }}">Back</a></div>
        <form method="POST" action="{{ route('courses.update', $course) }}">
            @csrf
            @method('PUT')
            <x-courses.form :course="$course" />
            <button class="btn" type="submit">Save Changes</button>
        </form>
    </div>
</x-layouts.app>
