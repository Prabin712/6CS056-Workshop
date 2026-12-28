<nav class="navbar">
    <div>
        <a href="/">
            <strong>Training Institute</strong>
        </a>
    </div>

    <div>
        @guest
            <a href="/register">Register</a>
            <a href="{{ route('login') }}">Login</a>
        @endguest

        @auth
            <a href="{{ route('students.index') }}">Students</a>
            <a href="{{ route('courses.index') }}">Courses</a>

            <form action="/logout" method="POST" style="display: inline;">
                @csrf
                <button type="submit">Log Out</button>
            </form>
        @endauth
    </div>
</nav>
