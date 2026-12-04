@extends('layouts.app')
@section('title', 'Login')
@section('content')
<div class="card" style="max-width:520px;margin:auto;">
    <div class="header"><h1>Login</h1></div>
    @if ($errors->any())
        <div class="errors"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif
    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="field">
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
        </div>
        <div class="field">
            <label for="password">Password</label>
            <input id="password" type="password" name="password" required>
        </div>
        <button class="btn" type="submit">Login</button>
    </form>
</div>
@endsection
