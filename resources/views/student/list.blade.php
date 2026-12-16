<x-layouts.app title="Students">
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Students</h1>
            <p class="mt-1 text-sm text-gray-600">Browse and manage student records.</p>
        </div>
        <a href="{{ route('students.create') }}" class="rounded-md bg-blue-600 px-4 py-2 text-center text-sm font-semibold text-white hover:bg-blue-700">Create Student</a>
    </div>
    <div class="mb-4 max-w-md">
        <label for="student-search" class="mb-2 block text-sm font-medium text-gray-700">Search Students</label>
        <input type="search" id="student-search" placeholder="Search students..." class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
    </div>
    <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[600px]">
                <thead class="bg-gray-100">
                    <tr class="text-left text-sm text-gray-700">
                        <th class="px-4 py-3 font-semibold">ID</th>
                        <th class="px-4 py-3 font-semibold">Name</th>
                        <th class="px-4 py-3 font-semibold">Email</th>
                        <th class="px-4 py-3 font-semibold whitespace-nowrap">Phone</th>
                        <th class="px-4 py-3 font-semibold whitespace-nowrap">Actions</th>
                    </tr>
                </thead>
                <tbody id="student-table-body" class="divide-y divide-gray-200 text-sm">
                    {{-- Students will be loaded using Fetch API --}}
                </tbody>
            </table>
        </div>
    </div>
    <div id="student-pagination" class="mt-4 flex items-center justify-between gap-3">
        <button type="button" id="student-previous" disabled class="rounded-md border border-gray-300 px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50">Previous</button>
        <span id="student-page" class="text-sm text-gray-600">Page 1</span>
        <button type="button" id="student-next" disabled class="rounded-md border border-gray-300 px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50">Next</button>
    </div>

    <script>
        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;
        let studentSearchTimeout;

        const studentTableBody = document.querySelector('#student-table-body');
        const studentSearch = document.querySelector('#student-search');

        async function loadStudents(page = 1) {
            studentController?.abort();
            studentController = new AbortController();

            const params = new URLSearchParams({
                page: String(page),
                search: studentSearch.value
            });
            const url = `{{ route('students.data') }}?${params.toString()}`;

            try {
                const response = await fetch(url, {
                    headers: { Accept: 'application/json' },
                    signal: studentController.signal
                });

                if (!response.ok) {
                    throw new Error(`Student request failed with status ${response.status}`);
                }

                const data = await response.json();
                studentTableBody.innerHTML = renderStudents(data);
                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;
                updateStudentPagination(currentStudentPage, lastStudentPage);
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                console.error('Unable to load students.', error);
                studentTableBody.innerHTML =
                    '<tr><td colspan="5" class="px-4 py-6 text-center text-red-600">Unable to load students. Please try again.</td></tr>';
            }
        }

        function escapeHtml(value) {
            return String(value ?? '').replace(/[&<>"']/g, character => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            })[character]);
        }

        function renderStudents(data) {
            if (data.students.length === 0) {
                return '<tr><td colspan="5" class="px-4 py-6 text-center text-gray-500">No students found.</td></tr>';
            }

            return data.students.map(student => {
                const id = encodeURIComponent(student.id);
                return `
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 text-gray-700">${escapeHtml(student.id)}</td>
                        <td class="px-4 py-3 font-medium whitespace-nowrap text-gray-900">${escapeHtml(student.name)}</td>
                        <td class="px-4 py-3 text-gray-700">${escapeHtml(student.email)}</td>
                        <td class="px-4 py-3 whitespace-nowrap text-gray-700">${escapeHtml(student.phone)}</td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            <a class="mr-3 text-sm font-medium text-blue-600 hover:text-blue-800" href="/students/${id}">View</a>
                            <a class="text-sm font-medium text-blue-600 hover:text-blue-800" href="/students/${id}/edit">Edit</a>
                        </td>
                    </tr>
                `;
            }).join('');
        }

        function updateStudentPagination(currentPage, lastPage) {
            document.querySelector('#student-previous').disabled = currentPage === 1;
            document.querySelector('#student-next').disabled = currentPage === lastPage;
            document.querySelector('#student-page').textContent = `Page ${currentPage}`;
        }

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

        studentSearch.addEventListener('input', function () {
            clearTimeout(studentSearchTimeout);
            studentSearchTimeout = setTimeout(() => loadStudents(1), 300);
        });
    </script>
</x-layouts.app>
