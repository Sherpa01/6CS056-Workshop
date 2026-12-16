<x-layouts.app title="Students">
    <h1>Students</h1>
    <a href="{{ route('students.create') }}" class="btn">Create Student</a>

    <div class="form-group search-box">
        <label for="student-search">Search Students</label>
        <input type="search" id="student-search" placeholder="Search students...">
    </div>

    <p id="student-message" class="search-message" role="status"></p>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody id="student-table-body">
            {{-- Students will be loaded using Fetch API --}}
        </tbody>
    </table>

    <div id="student-pagination" class="pagination">
        <button type="button" id="student-previous" class="btn" disabled>Previous</button>
        <span id="student-page">Page 1</span>
        <button type="button" id="student-next" class="btn">Next</button>
    </div>

    <script>
        const studentDataUrl = @json(route('students.data'));
        const studentSearch = document.querySelector('#student-search');
        const studentTableBody = document.querySelector('#student-table-body');
        const studentMessage = document.querySelector('#student-message');

        // Pagination state
        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null; // cancels the previous request
        let studentSearchTimeout;     // used for debouncing

        async function loadStudents(page = 1) {
            const search = studentSearch.value.trim();
            const params = new URLSearchParams({ search: search, page: page });

            // Abort the previous request, then start a new one
            if (studentController) {
                studentController.abort();
            }
            studentController = new AbortController();

            try {
                const response = await fetch(`${studentDataUrl}?${params}`, {
                    headers: { 'Accept': 'application/json' },
                    signal: studentController.signal,
                });

                if (response.status === 401) {
                    showStudentError('Your session has expired. Please log in again.');
                    return;
                }
                if (!response.ok) {
                    showStudentError(`The server could not load students (error ${response.status}). Please try again.`);
                    return;
                }

                const data = await response.json();
                studentMessage.textContent = '';
                studentMessage.classList.remove('error');

                studentTableBody.innerHTML = renderStudents(data);

                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;
                updateStudentPagination(currentStudentPage, lastStudentPage);
            } catch (error) {
                // A cancelled request is expected, not an error
                if (error.name === 'AbortError') {
                    return;
                }
                showStudentError('Could not reach the server. Check your connection and try again.');
            }
        }

        function showStudentError(message) {
            studentMessage.textContent = message;
            studentMessage.classList.add('error');
            // Do not leave older results on screen, and stop paging until data loads
            studentTableBody.innerHTML = '<tr><td colspan="5">Students could not be loaded.</td></tr>';
            document.querySelector('#student-previous').disabled = true;
            document.querySelector('#student-next').disabled = true;
        }

        function renderStudents(data) {
            if (data.students.length === 0) {
                return `
                    <tr>
                        <td colspan="5">No students found.</td>
                    </tr>
                `;
            }

            let studentTableRows = '';

            data.students.forEach(student => {
                studentTableRows += `
                    <tr>
                        <td>${student.id}</td>
                        <td>${escapeHtml(student.name)}</td>
                        <td>${escapeHtml(student.email)}</td>
                        <td>${escapeHtml(student.phone)}</td>
                        <td>
                            <a href="/students/${student.id}">View</a>
                            <a href="/students/${student.id}/edit">Edit</a>
                            ${deleteForm(`/students/${student.id}`)}
                        </td>
                    </tr>
                `;
            });

            return studentTableRows;
        }

        function updateStudentPagination(currentStudentPage, lastStudentPage) {
            const previousButton = document.querySelector('#student-previous');
            const nextButton = document.querySelector('#student-next');
            const pageLabel = document.querySelector('#student-page');

            // Disable Previous on the first page
            previousButton.disabled = currentStudentPage === 1;

            // Disable Next on the last page
            nextButton.disabled = currentStudentPage === lastStudentPage;

            // Display the current page
            pageLabel.textContent = `Page ${currentStudentPage} of ${lastStudentPage}`;
        }

        // First page is loaded with Fetch once the page is ready
        document.addEventListener('DOMContentLoaded', function () {
            loadStudents(1);
        });

        document.querySelector('#student-next').addEventListener('click', function () {
            if (currentStudentPage < lastStudentPage) {
                loadStudents(currentStudentPage + 1);
            }
        });

        document.querySelector('#student-previous').addEventListener('click', function () {
            if (currentStudentPage > 1) {
                loadStudents(currentStudentPage - 1);
            }
        });

        // Debounced search, always starting again from page 1
        studentSearch.addEventListener('input', function () {
            clearTimeout(studentSearchTimeout);
            studentSearchTimeout = setTimeout(() => loadStudents(1), 300);
        });
    </script>
</x-layouts.app>
