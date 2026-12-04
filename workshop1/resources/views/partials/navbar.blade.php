<nav>
    <div class="nav-inner">
        <a class="brand" href="{{ route('students.index') }}">Training Institute</a>
        <div class="links">
            <a href="{{ route('students.index') }}" @class(['active' => request()->routeIs('students.*')])>Students</a>
            <a href="{{ route('courses.index') }}" @class(['active' => request()->routeIs('courses.*')])>Courses</a>
        </div>
    </div>
</nav>
