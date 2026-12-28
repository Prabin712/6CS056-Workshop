
<x-layouts.app title="Student Details">

    <h1>Student Details</h1>

    <table>
        <tr>
            <th>ID</th>
            <td>{{ $student->id }}</td>
        </tr>

        <tr>
            <th>Name</th>
            <td>{{ $student->name }}</td>
        </tr>

        <tr>
            <th>Email</th>
            <td>{{ $student->email }}</td>
        </tr>

        <tr>
            <th>Phone</th>
            <td>{{ $student->phone }}</td>
        </tr>

        <tr>
            <th>Address</th>
            <td>{{ $student->address }}</td>
        </tr>

        <tr>
            <th>Date of Birth</th>
            <td>{{ $student->date_of_birth->format('d M Y') }}</td>
        </tr>

        <tr>
            <th>Age</th>
            <td>{{ $student->age }} years</td>
        </tr>
    </table>

    <br>

    <a href="{{ route('students.edit', $student) }}"
       class="btn btn-primary">
        Edit Student
    </a>

    <a href="{{ route('students.index') }}"
       class="btn btn-secondary">
        Back to Students
    </a>

</x-layouts.app>
