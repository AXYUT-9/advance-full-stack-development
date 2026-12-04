<x-layouts.app title="Courses">
    <div class="card">
        <div class="header"><h1>Courses</h1><a class="btn" href="{{ route('courses.create') }}">Add Course</a></div>
        @if ($courses->isEmpty())
            <p>No courses found.</p>
        @else
            <table>
                <thead><tr><th>Name</th><th>Duration</th><th>Fee</th><th>Difficulty</th><th>Status</th><th>Actions</th></tr></thead>
                <tbody>
                @foreach ($courses as $course)
                    <tr>
                        <td data-label="Name">{{ $course->name }}</td>
                        <td data-label="Duration">{{ $course->duration }} weeks</td>
                        <td data-label="Fee">${{ number_format($course->fee, 2) }}</td>
                        <td data-label="Difficulty">{{ $course->difficulty }}</td>
                        <td data-label="Status">{{ $course->is_active ? 'Active' : 'Inactive' }}</td>
                        <td data-label="Actions">
                            <div class="actions">
                                <a class="btn btn-sm btn-secondary" href="{{ route('courses.show', $course) }}">View</a>
                                <a class="btn btn-sm" href="{{ route('courses.edit', $course) }}">Edit</a>
                                <x-delete-form :action="route('courses.destroy', $course)" label="Delete" confirm-message="Delete this course?" />
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
            <div class="pagination">{{ $courses->links() }}</div>
        @endif
    </div>
</x-layouts.app>
