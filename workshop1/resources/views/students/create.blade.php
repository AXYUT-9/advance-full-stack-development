@extends('layouts.app')
@section('title', 'Create Student')
@section('content')
<div class="card">
    <div class="header"><h1>Create Student</h1><a class="btn btn-secondary" href="{{ route('students.index') }}">Back</a></div>
    @if ($errors->any())<div class="errors"><strong>Please correct the following:</strong><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    <form method="POST" action="{{ route('students.store') }}">@csrf
        <div class="grid">
            <div class="field"><label for="name">Full Name</label><input id="name" name="name" value="{{ old('name') }}" required></div>
            <div class="field"><label for="email">Email</label><input id="email" type="email" name="email" value="{{ old('email') }}" required></div>
            <div class="field"><label for="phone">Phone</label><input id="phone" name="phone" value="{{ old('phone') }}" required></div>
            <div class="field"><label for="date_of_birth">Date of Birth</label><input id="date_of_birth" type="date" name="date_of_birth" value="{{ old('date_of_birth') }}" required></div>
        </div>
        <div class="field"><label for="address">Address</label><textarea id="address" name="address" required>{{ old('address') }}</textarea></div>
        <button class="btn" type="submit">Create Student</button>
    </form>
</div>
@endsection
