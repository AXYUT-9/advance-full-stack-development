@extends('layouts.app')
@section('title', 'Edit Course')
@section('content')
<div class="card">
    <div class="header"><h1>Edit Course</h1><a class="btn btn-secondary" href="{{ route('courses.index') }}">Back</a></div>
    @if ($errors->any())<div class="errors"><strong>Please correct the following:</strong><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    <form method="POST" action="{{ route('courses.update', $course) }}">@csrf @method('PUT')
        <div class="grid">
            <div class="field"><label for="name">Course Name</label><input id="name" name="name" value="{{ old('name', $course->name) }}" required></div>
            <div class="field"><label for="duration">Duration (weeks)</label><input id="duration" type="number" min="1" name="duration" value="{{ old('duration', $course->duration) }}" required></div>
            <div class="field"><label for="fee">Fee</label><input id="fee" type="number" min="0" step="0.01" name="fee" value="{{ old('fee', $course->fee) }}" required></div>
            <div class="field"><label for="difficulty">Difficulty</label><select id="difficulty" name="difficulty" required>@foreach (['Beginner','Intermediate','Advanced'] as $level)<option value="{{ $level }}" @selected(old('difficulty', $course->difficulty) === $level)>{{ $level }}</option>@endforeach</select></div>
        </div>
        <div class="field"><label for="description">Description</label><textarea id="description" name="description" required>{{ old('description', $course->description) }}</textarea></div>
        <div class="field check"><input id="is_active" type="checkbox" name="is_active" value="1" @checked(old('is_active', $course->is_active))><label for="is_active" style="margin:0">Course is active</label></div>
        <button class="btn" type="submit">Save Changes</button>
    </form>
</div>
@endsection
