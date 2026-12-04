<nav>
    <div class="nav-inner">
        <a class="brand" href="{{ route('students.index') }}">Training Institute</a>
        <div class="links">
            @auth
                <a href="{{ route('students.index') }}" @class(['active' => request()->routeIs('students.*')])>Students</a>
                <a href="{{ route('courses.index') }}" @class(['active' => request()->routeIs('courses.*')])>Courses</a>
                <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                    @csrf
                    <button type="submit" class="btn btn-sm">Log Out</button>
                </form>
            @endauth
            @guest
                <a href="{{ route('register') }}">Register</a>
                <a href="{{ route('login') }}">Login</a>
            @endguest
        </div>
    </div>
</nav>
