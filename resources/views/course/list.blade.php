<x-layouts.app title="Courses">
    {{-- Title and main action: stacked on mobile, side by side from md up --}}
    <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900">Courses</h1>
            <p class="mt-1 text-sm text-gray-500">
                {{ auth()->user()->role === 'admin'
                    ? 'All courses created by every staff member.'
                    : 'The courses you have created.' }}
            </p>
        </div>
        <x-button :href="route('courses.create')" class="w-full md:w-auto">+ Add Course</x-button>
    </div>

    <div class="mt-6 rounded-lg border border-gray-200 bg-white shadow-sm">
        <div class="border-b border-gray-200 p-4">
            <label for="course-search" class="mb-1 block text-sm font-medium text-gray-700">Search Courses</label>
            <input type="search" id="course-search" placeholder="Search by course name..."
                   class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm shadow-sm placeholder:text-gray-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30 md:max-w-sm">
            <p id="course-message" class="mt-2 min-h-5 text-sm" role="status"></p>
        </div>

        {{-- On narrow screens the table scrolls sideways instead of squashing --}}
        <div class="overflow-x-auto">
            <table class="w-full min-w-[760px] text-left text-sm">
                <thead class="bg-gray-50 text-xs font-semibold uppercase tracking-wide text-gray-500">
                    <tr>
                        <th class="px-4 py-3">ID</th>
                        <th class="px-4 py-3">Name</th>
                        <th class="px-4 py-3">Duration</th>
                        <th class="px-4 py-3">Fee</th>
                        <th class="px-4 py-3">Difficulty</th>
                        <th class="px-4 py-3">Active</th>
                        <th class="px-4 py-3">Owner</th>
                        <th class="px-4 py-3">Actions</th>
                    </tr>
                </thead>
                <tbody id="course-results" class="divide-y divide-gray-200">
                    @forelse($courses as $course)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 whitespace-nowrap text-gray-500">{{ $course->id }}</td>
                            <td class="px-4 py-3 whitespace-nowrap font-medium text-gray-900">{{ $course->name }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-gray-700">{{ $course->duration }} weeks</td>
                            <td class="px-4 py-3 whitespace-nowrap text-gray-700">{{ number_format($course->fee, 2) }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-gray-700">{{ $course->difficulty }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span class="{{ $course->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-700' }} inline-flex rounded-full px-2.5 py-0.5 text-xs font-medium">
                                    {{ $course->is_active ? 'Yes' : 'No' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-gray-700">{{ $course->user->name }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <div class="flex items-center gap-3">
                                    <a href="{{ route('courses.show', $course) }}" class="font-medium text-blue-600 hover:text-blue-800 hover:underline">View</a>
                                    <a href="{{ route('courses.edit', $course) }}" class="font-medium text-blue-600 hover:text-blue-800 hover:underline">Edit</a>
                                    <x-delete-form :action="route('courses.destroy', $course)" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-8 text-center text-gray-500">No courses found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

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
                courseMessage.classList.remove('text-red-600');

                courseResults.innerHTML = data.courses.length === 0
                    ? '<tr><td colspan="8" class="px-4 py-8 text-center text-gray-500">No courses found.</td></tr>'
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
            courseMessage.classList.add('text-red-600');
            // Do not leave the results of an older search on screen
            courseResults.innerHTML = '<tr><td colspan="8" class="px-4 py-8 text-center text-gray-500">Courses could not be loaded.</td></tr>';
        }

        // Debouncing: wait until the user stops typing for 300 ms
        // before sending one request, instead of one per keystroke
        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimeout);
            courseMessage.classList.remove('text-red-600');

            const value = this.value;
            searchTimeout = setTimeout(() => searchCourses(value), 300);
        });

        function buildTableRow(course) {
            const fee = Number(course.fee).toLocaleString('en-US',
                { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            const badge = course.is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-700';

            return `
                <tr class="hover:bg-gray-50">
                    <td class="${tableCell} text-gray-500">${course.id}</td>
                    <td class="${tableCell} font-medium text-gray-900">${escapeHtml(course.name)}</td>
                    <td class="${tableCell}">${course.duration} weeks</td>
                    <td class="${tableCell}">${fee}</td>
                    <td class="${tableCell}">${escapeHtml(course.difficulty)}</td>
                    <td class="${tableCell}">
                        <span class="${badge} inline-flex rounded-full px-2.5 py-0.5 text-xs font-medium">${course.is_active ? 'Yes' : 'No'}</span>
                    </td>
                    <td class="${tableCell}">${escapeHtml(course.owner)}</td>
                    <td class="${tableCell}">
                        <div class="flex items-center gap-3">
                            <a href="/courses/${course.id}" class="${tableLink}">View</a>
                            <a href="/courses/${course.id}/edit" class="${tableLink}">Edit</a>
                            ${deleteForm(`/courses/${course.id}`)}
                        </div>
                    </td>
                </tr>
            `;
        }
    </script>
</x-layouts.app>
