<!DOCTYPE html>
<html>
<head>
    <title>Course Management</title>
</head>
<body>

    <h1>Course Management System</h1>

    <a href="{{ route('courses.create') }}">+ Add New Course</a>

    <br><br>

    <a href="{{ route('students.index') }}">Go to Student Management</a>

    <br><br>

    @if (session('success'))
        <p style="color: green;">
            {{ session('success') }}
        </p>
    @endif

    <h2>All Courses</h2>

    @if ($courses->count() > 0)

        <table border="1" cellpadding="10">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Course Name</th>
                    <th>Description</th>
                    <th>Duration (Weeks)</th>
                    <th>Fee</th>
                    <th>Difficulty</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                @foreach ($courses as $course)

                    <tr>
                        <td>{{ $course->id }}</td>
                        <td>{{ $course->name }}</td>
                        <td>{{ $course->description }}</td>
                        <td>{{ $course->duration_weeks }}</td>
                        <td>{{ $course->fee }}</td>
                        <td>{{ $course->difficulty }}</td>
                        <td>{{ $course->is_active ? 'Active' : 'Inactive' }}</td>

                        <td>
                            <a href="{{ route('courses.show', $course->id) }}">View</a>
                            |
                            <a href="{{ route('courses.edit', $course->id) }}">Edit</a>
                            |
                            <form
                                action="{{ route('courses.destroy', $course->id) }}"
                                method="POST"
                                style="display: inline;"
                                onsubmit="return confirm('Are you sure you want to delete this course?');"
                            >
                                @csrf
                                @method('DELETE')
                                <button type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>

                @endforeach

            </tbody>

        </table>

    @else

        <p>No courses added yet.</p>

    @endif

</body>
</html>