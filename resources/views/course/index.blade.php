
<x-layouts.app title="Courses">

    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Course Management
            </h1>
            <p class="text-gray-500 mt-1">
                Manage all available courses here.
            </p>
        </div>

        <a href="{{ route('courses.create') }}"
           class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-md font-medium text-center transition">
            Add New Course
        </a>
    </div>

    <div class="bg-white rounded-lg shadow-md border border-gray-200 p-4 sm:p-6">

        <!-- Course Search -->
        <div class="mb-6">
            <label for="course-search"
                   class="block text-sm font-medium text-gray-700 mb-2">
                Search Courses
            </label>

            <input
                type="search"
                id="course-search"
                placeholder="Search by course name..."
                class="block w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none"
            >
        </div>

        <!-- Responsive Table -->
        <div class="overflow-x-auto">
            <table class="w-full min-w-[750px] text-sm text-left text-gray-700">

                <thead class="bg-gray-100 text-gray-700 uppercase text-xs">
                    <tr>
                        <th class="px-4 py-3">ID</th>
                        <th class="px-4 py-3">Name</th>
                        <th class="px-4 py-3">Duration</th>
                        <th class="px-4 py-3">Fee</th>
                        <th class="px-4 py-3">Difficulty</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Actions</th>
                    </tr>
                </thead>

                <tbody id="course-results" class="divide-y divide-gray-200">

                    @forelse ($courses as $course)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">{{ $course->id }}</td>
                            <td class="px-4 py-3 font-medium">{{ $course->name }}</td>
                            <td class="px-4 py-3">{{ $course->duration_weeks }} weeks</td>
                            <td class="px-4 py-3">{{ number_format($course->fee, 2) }}</td>
                            <td class="px-4 py-3">{{ $course->difficulty }}</td>
                            <td class="px-4 py-3">
                                {{ $course->is_active ? 'Active' : 'Inactive' }}
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('courses.show', $course) }}"
                                       class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded transition">
                                        View
                                    </a>

                                    <a href="{{ route('courses.edit', $course) }}"
                                       class="bg-gray-600 hover:bg-gray-700 text-white px-3 py-1 rounded transition">
                                        Edit
                                    </a>

                                    <x-delete-form
                                        :action="route('courses.destroy', $course)"
                                    />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-6 text-center text-gray-500">
                                No courses available yet.
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>
    </div>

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
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3">${id}</td>
                        <td class="px-4 py-3 font-medium">${escapeHTML(course.name)}</td>
                        <td class="px-4 py-3">${escapeHTML(course.duration_weeks)} weeks</td>
                        <td class="px-4 py-3">${Number(course.fee).toFixed(2)}</td>
                        <td class="px-4 py-3">${escapeHTML(course.difficulty)}</td>
                        <td class="px-4 py-3">${course.is_active ? 'Active' : 'Inactive'}</td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-2">
                                <a href="/courses/${id}"
                                   class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded transition">
                                    View
                                </a>

                                <a href="/courses/${id}/edit"
                                   class="bg-gray-600 hover:bg-gray-700 text-white px-3 py-1 rounded transition">
                                    Edit
                                </a>

                                <form method="POST" action="/courses/${id}">
                                    <input type="hidden" name="_token"
                                        value="${escapeHTML(document.querySelector('meta[name=csrf-token]')?.content || '')}">
                                    <input type="hidden" name="_method" value="DELETE">
                                    <button type="submit"
                                        class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded transition">
                                        Delete
                                    </button>
                                </form>
                            </div>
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
                            '<tr><td colspan="7" class="px-4 py-6 text-center text-gray-500">No courses found.</td></tr>';
                        return;
                    }

                    results.innerHTML = courses.map(buildTableRow).join('');

                } catch (error) {
                    if (error.name === 'AbortError') {
                        return;
                    }

                    results.innerHTML =
                        '<tr><td colspan="7" class="px-4 py-6 text-center text-red-600">Something went wrong. Please try again.</td></tr>';
                }
            }

            searchInput.addEventListener('input', function () {
                clearTimeout(debounceTimer);

                debounceTimer = setTimeout(searchCourses, 300);
            });

        });
    </script>

</x-layouts.app>
