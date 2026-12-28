
<x-layouts.app title="Students">

    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Student Management
            </h1>
            <p class="text-gray-500 mt-1">
                Manage all registered students here.
            </p>
        </div>

        <a href="{{ route('students.create') }}"
           class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-md font-medium text-center transition">
            Add New Student
        </a>
    </div>

    <div class="bg-white rounded-lg shadow-md border border-gray-200 p-4 sm:p-6">

        <!-- Student Search -->
        <div class="mb-6">
            <label for="student-search"
                   class="block text-sm font-medium text-gray-700 mb-2">
                Search Students
            </label>

            <input
                type="search"
                id="student-search"
                placeholder="Search by name, email or phone..."
                class="block w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none"
            >
        </div>

        <!-- Responsive Student Table -->
        <div class="overflow-x-auto">
            <table class="w-full min-w-[700px] text-sm text-left text-gray-700">

                <thead class="bg-gray-100 text-gray-700 uppercase text-xs">
                    <tr>
                        <th class="px-4 py-3">ID</th>
                        <th class="px-4 py-3">Name</th>
                        <th class="px-4 py-3">Email</th>
                        <th class="px-4 py-3">Phone</th>
                        <th class="px-4 py-3">Age</th>
                        <th class="px-4 py-3">Actions</th>
                    </tr>
                </thead>

                <tbody id="student-table-body" class="divide-y divide-gray-200">
                    <tr>
                        <td colspan="6" class="px-4 py-6 text-center text-gray-500">
                            Loading students...
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div id="student-pagination"
             class="flex flex-col sm:flex-row items-center justify-between gap-4 mt-6">

            <button
                type="button"
                id="student-previous"
                disabled
                class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded-md transition disabled:opacity-40 disabled:cursor-not-allowed"
            >
                Previous
            </button>

            <span id="student-page" class="text-sm font-medium text-gray-600">
                Page 1
            </span>

            <button
                type="button"
                id="student-next"
                disabled
                class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md transition disabled:opacity-40 disabled:cursor-not-allowed"
            >
                Next
            </button>
        </div>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const searchInput = document.getElementById('student-search');
            const tableBody = document.getElementById('student-table-body');
            const previousButton = document.getElementById('student-previous');
            const nextButton = document.getElementById('student-next');
            const pageLabel = document.getElementById('student-page');

            let currentStudentPage = 1;
            let lastStudentPage = 1;
            let studentController = null;
            let debounceTimer;

            // Escape HTML to prevent unsafe output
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

            // Calculate student age
            function calculateAge(dateOfBirth) {
                if (!dateOfBirth) return 'N/A';

                const birthDate = new Date(dateOfBirth);
                const today = new Date();

                let age = today.getFullYear() - birthDate.getFullYear();

                const monthDifference = today.getMonth() - birthDate.getMonth();

                if (
                    monthDifference < 0 ||
                    (monthDifference === 0 && today.getDate() < birthDate.getDate())
                ) {
                    age--;
                }

                return age;
            }

            // Render student rows
            function renderStudents(students) {

                if (students.length === 0) {
                    tableBody.innerHTML = `
                        <tr>
                            <td colspan="6" class="px-4 py-6 text-center text-gray-500">
                                No students found.
                            </td>
                        </tr>
                    `;
                    return;
                }

                tableBody.innerHTML = students.map(student => `
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3">${Number(student.id)}</td>
                        <td class="px-4 py-3 font-medium">${escapeHTML(student.name)}</td>
                        <td class="px-4 py-3">${escapeHTML(student.email)}</td>
                        <td class="px-4 py-3">${escapeHTML(student.phone)}</td>
                        <td class="px-4 py-3">${calculateAge(student.date_of_birth)}</td>

                        <td class="px-4 py-3">
                            <div class="flex items-center gap-2">
                                <a href="/students/${Number(student.id)}"
                                   class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded transition">
                                    View
                                </a>

                                <a href="/students/${Number(student.id)}/edit"
                                   class="bg-gray-600 hover:bg-gray-700 text-white px-3 py-1 rounded transition">
                                    Edit
                                </a>

                                <form method="POST"
                                      action="/students/${Number(student.id)}">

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
                `).join('');
            }

            // Update pagination controls
            function updateStudentPagination() {

                pageLabel.textContent =
                    `Page ${currentStudentPage} of ${lastStudentPage}`;

                previousButton.disabled = currentStudentPage <= 1;

                nextButton.disabled =
                    currentStudentPage >= lastStudentPage;
            }

            // Fetch students from Laravel
            async function loadStudents(page = 1) {

                if (studentController) {
                    studentController.abort();
                }

                studentController = new AbortController();

                const params = new URLSearchParams({
                    search: searchInput.value,
                    page: page
                });

                try {

                    const response = await fetch(
                        `{{ route('students.data') }}?${params}`,
                        {
                            signal: studentController.signal
                        }
                    );

                    if (!response.ok) {
                        throw new Error('Failed to load students.');
                    }

                    const data = await response.json();

                    currentStudentPage = data.current_page;
                    lastStudentPage = data.last_page;

                    renderStudents(data.students);

                    updateStudentPagination();

                } catch (error) {

                    if (error.name === 'AbortError') {
                        return;
                    }

                    tableBody.innerHTML = `
                        <tr>
                            <td colspan="6" class="px-4 py-6 text-center text-red-600">
                                Something went wrong. Please try again.
                            </td>
                        </tr>
                    `;
                }
            }

            // Debounced search
            searchInput.addEventListener('input', function () {

                clearTimeout(debounceTimer);

                debounceTimer = setTimeout(function () {
                    loadStudents(1);
                }, 300);

            });

            // Previous page
            previousButton.addEventListener('click', function () {

                if (currentStudentPage > 1) {
                    loadStudents(currentStudentPage - 1);
                }

            });

            // Next page
            nextButton.addEventListener('click', function () {

                if (currentStudentPage < lastStudentPage) {
                    loadStudents(currentStudentPage + 1);
                }

            });

            // Load first page
            loadStudents(1);

        });
    </script>

</x-layouts.app>
