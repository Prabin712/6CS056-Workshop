
<x-layouts.app title="Courses">

    <h1>Course Management</h1>

    <p>Manage all available courses here.</p>

    <a href="{{ route('courses.create') }}" class="btn btn-primary">
        Add New Course
    </a>

    <br><br>

    <!-- Course Search -->
    <div class="form-group">
        <label for="course-search">Search Courses</label>
        <input
            type="search"
            id="course-search"
            placeholder="Search by course name..."
        >
    </div>

    <br>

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

        <tbody id="course-results">
            @forelse ($courses as $course)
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
                           class="btn btn-primary">View</a>

                        <a href="{{ route('courses.edit', $course) }}"
                           class="btn btn-secondary">Edit</a>

                        <x-delete-form
                            :action="route('courses.destroy', $course)"
                        />
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">No courses available yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const searchInput = document.getElementById('course-search');
            const results = document.getElementById('course-results');

            let debounceTimer;
            let controller = null;

            function escapeHTML(value) {
                return String(value ?? '').replace(/[&<>"']/g, function (char) {
                    return {
                        '&': '&amp;',
                        '<': '&lt;',
                        '>': '&gt;',
                        '"': '&quot;',
                        "'": '&#039;'
                    }[char];
                });
            }

            function buildTableRow(course) {
                const id = Number(course.id);

                return `
                    <tr>
                        <td>${id}</td>
                        <td>${escapeHTML(course.name)}</td>
                        <td>${escapeHTML(course.duration_weeks)} weeks</td>
                        <td>${Number(course.fee).toFixed(2)}</td>
                        <td>${escapeHTML(course.difficulty)}</td>
                        <td>${course.is_active ? 'Active' : 'Inactive'}</td>
                        <td>
                            <a href="/courses/${id}" class="btn btn-primary">View</a>
                            <a href="/courses/${id}/edit" class="btn btn-secondary">Edit</a>
                            <form method="POST" action="/courses/${id}"
                                  style="display:inline">
                                <input type="hidden" name="_token"
                                    value="${escapeHTML(document.querySelector('meta[name=csrf-token]')?.content || '')}">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                `;
            }

            async function searchCourses() {

                if (controller) {
                    controller.abort();
                }

                controller = new AbortController();

                const params = new URLSearchParams({
                    search: searchInput.value
                });

                try {
                    const response = await fetch(
                        `{{ route('courses.search') }}?${params}`,
                        { signal: controller.signal }
                    );

                    if (!response.ok) {
                        throw new Error('Failed to search courses.');
                    }

                    const courses = await response.json();

                    if (courses.length === 0) {
                        results.innerHTML =
                            '<tr><td colspan="7">No courses found.</td></tr>';
                        return;
                    }

                    results.innerHTML = courses.map(buildTableRow).join('');

                } catch (error) {
                    if (error.name === 'AbortError') {
                        return;
                    }

                    results.innerHTML =
                        '<tr><td colspan="7">Something went wrong. Please try again.</td></tr>';
                }
            }

            searchInput.addEventListener('input', function () {
                clearTimeout(debounceTimer);

                debounceTimer = setTimeout(searchCourses, 300);
            });

        });
    </script>

</x-layouts.app>
