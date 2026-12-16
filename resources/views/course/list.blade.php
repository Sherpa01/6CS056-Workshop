<x-layouts.app title="Courses">
    <h1>Courses</h1>
    <a href="{{ route('courses.create') }}" class="btn">Create Course</a>

    <div class="form-group search-box">
        <label for="course-search">Search Courses</label>
        <input type="search" id="course-search" placeholder="Search by course name...">
    </div>

    <p id="course-message" class="search-message" role="status"></p>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Duration</th>
                <th>Fee</th>
                <th>Difficulty</th>
                <th>Active</th>
                <th>Owner</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody id="course-results">
            @forelse($courses as $course)
                <tr>
                    <td>{{ $course->id }}</td>
                    <td>{{ $course->name }}</td>
                    <td>{{ $course->duration }} weeks</td>
                    <td>{{ number_format($course->fee, 2) }}</td>
                    <td>{{ $course->difficulty }}</td>
                    <td>{{ $course->is_active ? 'Yes' : 'No' }}</td>
                    <td>{{ $course->user->name }}</td>
                    <td>
                        <a href="{{ route('courses.show', $course) }}">View</a>
                        <a href="{{ route('courses.edit', $course) }}">Edit</a>
                        <x-delete-form :action="route('courses.destroy', $course)" />
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8">No courses found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <script>
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');
        const courseMessage = document.querySelector('#course-message');
        const searchUrl = @json(route('courses.search'));

        let searchTimeout;          // used for debouncing
        let searchController = null; // used to cancel the previous request

        async function searchCourses(search) {
            // Cancel the request that is still running, so an old response
            // can never overwrite the results of a newer search
            if (searchController) {
                searchController.abort();
            }
            searchController = new AbortController();

            const params = new URLSearchParams({ search: search });

            try {
                const response = await fetch(`${searchUrl}?${params}`, {
                    headers: { 'Accept': 'application/json' },
                    signal: searchController.signal,
                });

                if (response.status === 401) {
                    showCourseError('Your session has expired. Please log in again.');
                    return;
                }
                if (!response.ok) {
                    showCourseError(`The server could not search courses (error ${response.status}). Please try again.`);
                    return;
                }

                const data = await response.json();
                courseMessage.textContent = '';
                courseMessage.classList.remove('error');

                courseResults.innerHTML = data.courses.length === 0
                    ? '<tr><td colspan="8">No courses found.</td></tr>'
                    : data.courses.map(buildTableRow).join('');
            } catch (error) {
                // A cancelled request is expected, not an error
                if (error.name === 'AbortError') {
                    return;
                }
                showCourseError('Could not reach the server. Check your connection and try again.');
            }
        }

        function showCourseError(message) {
            courseMessage.textContent = message;
            courseMessage.classList.add('error');
            // Do not leave the results of an older search on screen
            courseResults.innerHTML = '<tr><td colspan="8">Courses could not be loaded.</td></tr>';
        }

        // Debouncing: wait until the user stops typing for 300 ms
        // before sending one request, instead of one per keystroke
        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimeout);
            courseMessage.classList.remove('error');

            const value = this.value;
            searchTimeout = setTimeout(() => searchCourses(value), 300);
        });

        function buildTableRow(course) {
            const fee = Number(course.fee).toLocaleString('en-US',
                { minimumFractionDigits: 2, maximumFractionDigits: 2 });

            return `
                <tr>
                    <td>${course.id}</td>
                    <td>${escapeHtml(course.name)}</td>
                    <td>${course.duration} weeks</td>
                    <td>${fee}</td>
                    <td>${escapeHtml(course.difficulty)}</td>
                    <td>${course.is_active ? 'Yes' : 'No'}</td>
                    <td>${escapeHtml(course.owner)}</td>
                    <td>
                        <a href="/courses/${course.id}">View</a>
                        <a href="/courses/${course.id}/edit">Edit</a>
                        ${deleteForm(`/courses/${course.id}`)}
                    </td>
                </tr>
            `;
        }
    </script>
</x-layouts.app>
