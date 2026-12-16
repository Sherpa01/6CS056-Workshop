<x-layouts.app title="Students">
    {{-- Title and main action: stacked on mobile, side by side from md up --}}
    <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900">Students</h1>
            <p class="mt-1 text-sm text-gray-500">All students of the institute, shared by every staff member.</p>
        </div>
        <x-button :href="route('students.create')" class="w-full md:w-auto">+ Add Student</x-button>
    </div>

    <div class="mt-6 rounded-lg border border-gray-200 bg-white shadow-sm">
        <div class="border-b border-gray-200 p-4">
            <label for="student-search" class="mb-1 block text-sm font-medium text-gray-700">Search Students</label>
            <input type="search" id="student-search" placeholder="Search students..."
                   class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm shadow-sm placeholder:text-gray-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30 md:max-w-sm">
            <p id="student-message" class="mt-2 min-h-5 text-sm" role="status"></p>
        </div>

        {{-- On narrow screens the table scrolls sideways instead of squashing --}}
        <div class="overflow-x-auto">
            <table class="w-full min-w-[680px] text-left text-sm">
                <thead class="bg-gray-50 text-xs font-semibold uppercase tracking-wide text-gray-500">
                    <tr>
                        <th class="px-4 py-3">ID</th>
                        <th class="px-4 py-3">Name</th>
                        <th class="px-4 py-3">Email</th>
                        <th class="px-4 py-3">Phone</th>
                        <th class="px-4 py-3">Actions</th>
                    </tr>
                </thead>
                <tbody id="student-table-body" class="divide-y divide-gray-200">
                    {{-- Students will be loaded using Fetch API --}}
                </tbody>
            </table>
        </div>

        <div id="student-pagination" class="flex items-center justify-between gap-3 border-t border-gray-200 px-4 py-3">
            <x-button id="student-previous" variant="secondary" disabled>Previous</x-button>
            <span id="student-page" class="text-sm font-medium text-gray-700">Page 1</span>
            <x-button id="student-next" variant="secondary">Next</x-button>
        </div>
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
                studentMessage.classList.remove('text-red-600');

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
            studentMessage.classList.add('text-red-600');
            // Do not leave older results on screen, and stop paging until data loads
            studentTableBody.innerHTML = '<tr><td colspan="5" class="px-4 py-8 text-center text-gray-500">Students could not be loaded.</td></tr>';
            document.querySelector('#student-previous').disabled = true;
            document.querySelector('#student-next').disabled = true;
        }

        function renderStudents(data) {
            if (data.students.length === 0) {
                return `
                    <tr>
                        <td colspan="5" class="px-4 py-8 text-center text-gray-500">No students found.</td>
                    </tr>
                `;
            }

            let studentTableRows = '';

            data.students.forEach(student => {
                studentTableRows += `
                    <tr class="hover:bg-gray-50">
                        <td class="${tableCell} text-gray-500">${student.id}</td>
                        <td class="${tableCell} font-medium text-gray-900">${escapeHtml(student.name)}</td>
                        <td class="${tableCell}">${escapeHtml(student.email)}</td>
                        <td class="${tableCell}">${escapeHtml(student.phone)}</td>
                        <td class="${tableCell}">
                            <div class="flex items-center gap-3">
                                <a href="/students/${student.id}" class="${tableLink}">View</a>
                                <a href="/students/${student.id}/edit" class="${tableLink}">Edit</a>
                                ${deleteForm(`/students/${student.id}`)}
                            </div>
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
