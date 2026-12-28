
<!DOCTYPE html>
<html>
<head>
    <title>Student Management</title>
</head>
<body>

    <h1>Student Management System</h1>

    <a href="{{ route('students.create') }}">
        + Register New Student
    </a>

    <br><br>

    @if (session('success'))
        <p style="color: green;">
            {{ session('success') }}
        </p>
    @endif

    <h2>All Students</h2>

    @if ($students->count() > 0)

        <table border="1" cellpadding="10">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Address</th>
                    <th>Date of Birth</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                @foreach ($students as $student)

                    <tr>
                        <td>{{ $student->id }}</td>
                        <td>{{ $student->name }}</td>
                        <td>{{ $student->email }}</td>
                        <td>{{ $student->phone }}</td>
                        <td>{{ $student->address }}</td>
                        <td>{{ $student->date_of_birth }}</td>

                        <td>

                            <!-- View Student -->
                            <a href="{{ route('students.show', $student->id) }}">
                                View
                            </a>

                            |

                            <!-- Edit Student -->
                            <a href="{{ route('students.edit', $student->id) }}">
                                Edit
                            </a>

                            |

                            <!-- Delete Student -->
                            <form
                                action="{{ route('students.destroy', $student->id) }}"
                                method="POST"
                                style="display: inline;"
                                onsubmit="return confirm('Are you sure you want to delete this student?');"
                            >

                                @csrf
                                @method('DELETE')

                                <button type="submit">
                                    Delete
                                </button>

                            </form>

                        </td>
                    </tr>

                @endforeach

            </tbody>

        </table>

    @else

        <p>No students registered yet.</p>

    @endif

</body>
</html>
