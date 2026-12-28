
<x-layouts.app title="Courses">

    <h1>Course Management</h1>

    <p>Manage all available courses here.</p>

    <a href="{{ route('courses.create') }}" class="btn btn-primary">
        Add New Course
    </a>

    <br><br>

    @if ($courses->isEmpty())
        <p>No courses available yet.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Duration</th>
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
                        <td>{{ $course->duration_weeks }} weeks</td>
                        <td>{{ number_format($course->fee, 2) }}</td>
                        <td>{{ $course->difficulty }}</td>
                        <td>
                            {{ $course->is_active ? 'Active' : 'Inactive' }}
                        </td>

                        <td>
                            <a href="{{ route('courses.show', $course) }}"
                               class="btn btn-primary">
                                View
                            </a>

                            <a href="{{ route('courses.edit', $course) }}"
                               class="btn btn-secondary">
                                Edit
                            </a>

                            <x-delete-form
                                :action="route('courses.destroy', $course)"
                            />
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

</x-layouts.app>
