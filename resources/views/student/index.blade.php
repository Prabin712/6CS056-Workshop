
<x-layouts.app title="Students">

    <h1>Student Management</h1>

    <p>Manage all registered students here.</p>

    <a href="{{ route('students.create') }}" class="btn btn-primary">
        Add New Student
    </a>

    <br><br>

    <!-- Student Search -->
    <div class="form-group">
        <label for="student-search">Search Students</label>
        <input
            type="search"
            id="student-search"
            placeholder="Search by name, email or phone..."
        >
    </div>

    <br>

    <!-- Student Table -->
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Age</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody id="student-table-body">
            <tr>
                <td colspan="6">Loading students...</td>
            </tr>
        </tbody>
    </table>

    <br>

    <!-- Pagination -->
    <div id="student-pagination">
        <button type="button" id="student-previous" disabled>
            Previous
        </button>

        <span id="student-page">Page 1</span>

        <button type="button" id="student-next" disabled>
            Next
        </button>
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
                            <td colspan="6">No students found.</td>
                        </tr>
                    `;
                    return;
                }

                tableBody.innerHTML = students.map(student => `
                    <tr>
                        <td>${Number(student.id)}</td>
                        <td>${escapeHTML(student.name)}</td>
                        <td>${escapeHTML(student.email)}</td>
                        <td>${escapeHTML(student.phone)}</td>
                        <td>${calculateAge(student.date_of_birth)}</td>

                        <td>
                            <a href="/students/${Number(student.id)}"
                               class="btn btn-primary">View</a>

                            <a href="/students/${Number(student.id)}/edit"
                               class="btn btn-secondary">Edit</a>

                            <form method="POST"
                                  action="/students/${Number(student.id)}"
                                  style="display:inline">

                                <input type="hidden" name="_token"
                                    value="${escapeHTML(document.querySelector('meta[name=csrf-token]')?.content || '')}">

                                <input type="hidden" name="_method" value="DELETE">

                                <button type="submit">Delete</button>
                            </form>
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
                            <td colspan="6">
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
