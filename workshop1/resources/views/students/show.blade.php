<x-layouts.app title="Student Details">
    <div class="card">
        <div class="header"><h1>Student Details</h1><a class="btn btn-secondary" href="{{ route('students.index') }}">Back</a></div>
        <dl class="detail">
            <dt>Name</dt><dd>{{ $student->name }}</dd>
            <dt>Email</dt><dd>{{ $student->email }}</dd>
            <dt>Phone</dt><dd>{{ $student->phone }}</dd>
            <dt>Address</dt><dd>{{ $student->address }}</dd>
            <dt>Date of Birth</dt><dd>{{ $student->date_of_birth->format('d M Y') }}</dd>
            <dt>Age</dt><dd>{{ $student->age }}</dd>
        </dl>
        <a class="btn" href="{{ route('students.edit', $student) }}">Edit Student</a>
    </div>
</x-layouts.app>
