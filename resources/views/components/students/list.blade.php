<x-layouts.app title="Students">
    <div class="space-y-6">
        <header class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-gray-900">Students</h1>
                <p class="mt-1 text-sm text-gray-600">Browse and manage student records.</p>
            </div>
            <a href="{{ route('students.create') }}" class="inline-flex w-full cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 sm:w-auto">
                + Create Student
            </a>
        </header>

        <section class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
            <div class="border-b border-gray-200 p-4 sm:p-5">
                <label for="student-search" class="mb-1 block text-sm font-medium text-gray-700">Search Students</label>
                <input
                    type="search"
                    id="student-search"
                    placeholder="Search students..."
                    class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30 sm:max-w-md"
                >
                <p id="student-error" class="mt-2 text-sm text-red-600" hidden></p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[600px] text-left text-sm">
                    <thead class="bg-gray-50 text-xs font-semibold uppercase tracking-wide text-gray-600">
                        <tr>
                            <th class="px-4 py-3">ID</th>
                            <th class="px-4 py-3">Name</th>
                            <th class="px-4 py-3">Email</th>
                            <th class="px-4 py-3">Phone</th>
                            <th class="px-4 py-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="student-table-body" class="divide-y divide-gray-100">
                        {{-- Students will be loaded using Fetch API --}}
                    </tbody>
                </table>
            </div>

            <div id="student-pagination" class="flex flex-col items-center justify-between gap-3 border-t border-gray-200 px-4 py-4 sm:flex-row sm:px-5">
                <button
                    type="button"
                    id="student-previous"
                    class="w-full cursor-pointer rounded-md border border-gray-300 bg-white px-3 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50 sm:w-auto"
                    disabled
                >
                    Previous
                </button>

                <span id="student-page" class="text-sm text-gray-600">
                    Page 1
                </span>

                <button
                    type="button"
                    id="student-next"
                    class="w-full cursor-pointer rounded-md bg-blue-600 px-3 py-2 text-sm font-medium text-white transition-colors hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-50 sm:w-auto"
                >
                    Next
                </button>
            </div>
        </section>
    </div>

    <script>
        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;
        let studentSearchTimeout = null;

        function escapeHtml(value) {
            return String(value ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        function renderStudents(data) {
            let studentTableRows = '';

            if (data.students.length === 0) {
                studentTableRows = `
                    <tr>
                        <td colspan="5" class="px-4 py-8 text-center text-gray-500">No students found.</td>
                    </tr>
                `;

                return studentTableRows;
            }

            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';

            data.students.forEach(student => {
                const id = Number(student.id);
                studentTableRows += `
                    <tr class="transition-colors hover:bg-gray-50">
                        <td class="whitespace-nowrap px-4 py-3 text-gray-600">${escapeHtml(id)}</td>
                        <td class="whitespace-nowrap px-4 py-3 font-medium text-gray-900">${escapeHtml(student.name)}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-gray-600">${escapeHtml(student.email)}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-gray-600">${escapeHtml(student.phone)}</td>
                        <td class="whitespace-nowrap px-4 py-3">
                            <div class="flex items-center gap-3">
                                <a class="font-medium text-blue-700 hover:text-blue-900 hover:underline" href="/students/${id}">View</a>
                                <a class="font-medium text-blue-700 hover:text-blue-900 hover:underline" href="/students/${id}/edit">Edit</a>
                                <form action="/students/${id}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this record?')">
                                    <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}" autocomplete="off">
                                    <input type="hidden" name="_method" value="DELETE">
                                    <button type="submit" class="cursor-pointer rounded-md bg-red-600 px-3 py-1.5 text-xs font-semibold text-white transition-colors hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">Delete</button>
                                </form>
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

            // Disable Previous on the first page.
            previousButton.disabled = currentStudentPage <= 1;

            // Disable Next on the last page.
            nextButton.disabled = currentStudentPage >= lastStudentPage;

            // Display the current page.
            pageLabel.textContent = `Page ${currentStudentPage}`;
        }

        async function loadStudents(page = 1) {
            const search = document.querySelector('#student-search').value.trim();
            const errorElement = document.querySelector('#student-error');

            const params = new URLSearchParams();
            if (search !== '') {
                params.set('search', search);
            }
            params.set('page', page);

            const url = `{{ route('students.data') }}?${params.toString()}`;

            if (studentController) {
                studentController.abort();
            }
            studentController = new AbortController();

            try {
                const response = await fetch(url, {
                    signal: studentController.signal,
                    headers: {
                        'Accept': 'application/json',
                    },
                });

                if (!response.ok) {
                    throw new Error(`Server responded with status ${response.status}`);
                }

                const data = await response.json();

                errorElement.hidden = true;
                errorElement.textContent = '';

                document.querySelector('#student-table-body').innerHTML = renderStudents(data);

                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;

                updateStudentPagination(currentStudentPage, lastStudentPage);
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                console.error('Failed to load students:', error);
                errorElement.textContent = 'Unable to load students right now. Please try again.';
                errorElement.hidden = false;
            }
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

        document.querySelector('#student-search').addEventListener('input', function () {
            clearTimeout(studentSearchTimeout);
            studentSearchTimeout = setTimeout(() => {
                loadStudents(1);
            }, 300);
        });
    </script>
</x-layouts.app>
