@extends('layouts.app')
@section('title', 'Students')
@section('content')
<div class="card">
    <div class="header"><h1>Students</h1><a class="btn" href="{{ route('students.create') }}">Add Student</a></div>
    @if ($students->isEmpty())
        <p>No students have been added yet.</p>
    @else
        <table>
            <thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Date of Birth</th><th>Actions</th></tr></thead>
            <tbody>
            @foreach ($students as $student)
                <tr>
                    <td data-label="Name">{{ $student->name }}</td>
                    <td data-label="Email">{{ $student->email }}</td>
                    <td data-label="Phone">{{ $student->phone }}</td>
                    <td data-label="Date of Birth">{{ $student->date_of_birth->format('d M Y') }}</td>
                    <td data-label="Actions"><div class="actions"><a class="btn btn-sm btn-secondary" href="{{ route('students.show', $student) }}">View</a><a class="btn btn-sm" href="{{ route('students.edit', $student) }}">Edit</a><form class="inline" method="POST" action="{{ route('students.destroy', $student) }}" onsubmit="return confirm('Delete this student?')">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Delete</button></form></div></td>
                </tr>
            @endforeach
            </tbody>
        </table>
        <div style="margin-top:20px">{{ $students->links() }}</div>
    @endif
</div>
@endsection
