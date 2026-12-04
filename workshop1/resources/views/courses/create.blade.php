<x-layouts.app title="Create Course">
    <div class="card">
        <div class="header"><h1>Create Course</h1><a class="btn btn-secondary" href="{{ route('courses.index') }}">Back</a></div>
        <form method="POST" action="{{ route('courses.store') }}">
            @csrf
            <x-courses.form />
            <button class="btn" type="submit">Create Course</button>
        </form>
    </div>
</x-layouts.app>
