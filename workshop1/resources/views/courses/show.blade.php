<x-layouts.app title="Course Details">
    <div class="card">
        <div class="header"><h1>Course Details</h1><a class="btn btn-secondary" href="{{ route('courses.index') }}">Back</a></div>
        <dl class="detail">
            <dt>Name</dt><dd>{{ $course->name }}</dd>
            <dt>Description</dt><dd>{{ $course->description }}</dd>
            <dt>Duration</dt><dd>{{ $course->duration }} weeks</dd>
            <dt>Fee</dt><dd>${{ number_format($course->fee, 2) }}</dd>
            <dt>Difficulty</dt><dd>{{ $course->difficulty }}</dd>
            <dt>Status</dt><dd>{{ $course->is_active ? 'Active' : 'Inactive' }}</dd>
        </dl>
        <a class="btn" href="{{ route('courses.edit', $course) }}">Edit Course</a>
    </div>
</x-layouts.app>
