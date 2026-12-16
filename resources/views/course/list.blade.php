<x-layouts.app title="Courses">
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Courses</h1>
            <p class="mt-1 text-sm text-gray-600">Browse and manage course records.</p>
        </div>
        <a href="{{ route('courses.create') }}" class="rounded-md bg-blue-600 px-4 py-2 text-center text-sm font-semibold text-white hover:bg-blue-700">Create Course</a>
    </div>
    <div class="mb-4 max-w-md">
        <label for="course-search" class="mb-2 block text-sm font-medium text-gray-700">Search Courses</label>
        <input
            type="search"
            id="course-search"
            placeholder="Search by course name..."
            class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200"
        >
    </div>
    <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[800px]">
                <thead class="bg-gray-100">
                    <tr class="text-left text-sm text-gray-700">
                        <th class="px-4 py-3 font-semibold">ID</th>
                        <th class="px-4 py-3 font-semibold">Name</th>
                        <th class="px-4 py-3 font-semibold whitespace-nowrap">Duration</th>
                        <th class="px-4 py-3 font-semibold">Fee</th>
                        <th class="px-4 py-3 font-semibold">Difficulty</th>
                        <th class="px-4 py-3 font-semibold">Active</th>
                        <th class="px-4 py-3 font-semibold whitespace-nowrap">Actions</th>
                    </tr>
                </thead>
                <tbody id="course-results" class="divide-y divide-gray-200 text-sm">
                    @forelse($courses as $course)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 text-gray-700">{{ $course->id }}</td>
                            <td class="px-4 py-3 font-medium whitespace-nowrap text-gray-900">{{ $course->name }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-gray-700">{{ $course->duration }} weeks</td>
                            <td class="px-4 py-3 whitespace-nowrap text-gray-700">{{ number_format($course->fee, 2) }}</td>
                            <td class="px-4 py-3 text-gray-700">{{ $course->difficulty }}</td>
                            <td class="px-4 py-3 text-gray-700">{{ $course->is_active ? 'Yes' : 'No' }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <a class="mr-3 text-sm font-medium text-blue-600 hover:text-blue-800" href="{{ route('courses.show', $course) }}">View</a>
                                <a class="mr-3 text-sm font-medium text-blue-600 hover:text-blue-800" href="{{ route('courses.edit', $course) }}">Edit</a>
                                <x-delete-form :action="route('courses.destroy', $course)" />
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-6 text-center text-gray-500">No courses found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <script>
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');
        let courseController = null;
        let searchTimeout;

        async function searchCourses(search) {
            courseController?.abort();
            courseController = new AbortController();
            const params = new URLSearchParams({ search });
            const url = `{{ route('courses.search') }}?${params.toString()}`;

            try {
                const response = await fetch(url, {
                    headers: { Accept: 'application/json' },
                    signal: courseController.signal
                });

                if (!response.ok) {
                    throw new Error(`Course search failed with status ${response.status}`);
                }

                const courses = await response.json();
                courseResults.innerHTML = courses.length
                    ? courses.map(buildTableRow).join('')
                    : '<tr><td colspan="7" class="px-4 py-6 text-center text-gray-500">No courses found.</td></tr>';
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                console.error('Unable to search courses.', error);
                courseResults.innerHTML =
                    '<tr><td colspan="7" class="px-4 py-6 text-center text-red-600">Unable to load courses. Please try again.</td></tr>';
            }
        }

        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => searchCourses(this.value), 300);
        });

        function escapeHtml(value) {
            return String(value ?? '').replace(/[&<>"']/g, character => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            })[character]);
        }

        function buildTableRow(course) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
            const id = encodeURIComponent(course.id);

            return `
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 text-gray-700">${escapeHtml(course.id)}</td>
                    <td class="px-4 py-3 font-medium whitespace-nowrap text-gray-900">${escapeHtml(course.name)}</td>
                    <td class="px-4 py-3 whitespace-nowrap text-gray-700">${escapeHtml(course.duration)} weeks</td>
                    <td class="px-4 py-3 whitespace-nowrap text-gray-700">Rs. ${Number(course.fee).toFixed(2)}</td>
                    <td class="px-4 py-3 text-gray-700">${escapeHtml(course.difficulty)}</td>
                    <td class="px-4 py-3 text-gray-700">${course.is_active ? 'Yes' : 'No'}</td>
                    <td class="px-4 py-3 whitespace-nowrap">
                        <a class="mr-3 text-sm font-medium text-blue-600 hover:text-blue-800" href="/courses/${id}">View</a>
                        <a class="mr-3 text-sm font-medium text-blue-600 hover:text-blue-800" href="/courses/${id}/edit">Edit</a>
                        <form action="/courses/${id}" method="POST" class="inline"
                            onsubmit="return confirm('Are you sure you want to delete this record?')">
                            <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}" autocomplete="off">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="cursor-pointer rounded-md border border-red-200 px-3 py-1.5 text-sm font-medium text-red-700 hover:bg-red-50">Delete</button>
                        </form>
                    </td>
                </tr>
            `;
        }
    </script>
</x-layouts.app>
