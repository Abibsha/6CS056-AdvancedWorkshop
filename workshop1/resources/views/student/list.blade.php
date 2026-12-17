<x-layouts.app title="Students">

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-800">Students</h1>
        <p class="mt-1 text-sm text-slate-500">
            Manage and view all registered students.
        </p>
    </div>

    <a href="{{ route('students.create') }}"
       class="inline-block px-4 py-2 rounded-md bg-blue-700 text-white hover:bg-blue-800 transition-colors">
        Create Student
    </a>

    <div class="bg-white border border-slate-200 rounded-lg shadow-sm p-4 mt-5">

        <div class="mb-5">
            <label for="student-search"
                   class="block text-sm font-medium text-slate-700 mb-1">
                Search Students
            </label>

            <input
                type="search"
                id="student-search"
                placeholder="Search students..."
                class="w-full px-3 py-2 border border-slate-300 rounded-md bg-slate-50 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"
            >
        </div>

        <div class="overflow-x-auto rounded-lg border border-slate-200">
            <table class="w-full min-w-[600px] text-sm text-left">

                <thead class="bg-slate-800 text-white">
                    <tr>
                        <th class="px-4 py-3 font-semibold whitespace-nowrap">ID</th>
                        <th class="px-4 py-3 font-semibold whitespace-nowrap">Name</th>
                        <th class="px-4 py-3 font-semibold whitespace-nowrap">Email</th>
                        <th class="px-4 py-3 font-semibold whitespace-nowrap">Phone</th>
                        <th class="px-4 py-3 font-semibold whitespace-nowrap">Actions</th>
                    </tr>
                </thead>

                <tbody id="student-table-body">
                </tbody>

            </table>
        </div>

        <div id="student-pagination"
             class="flex flex-wrap items-center gap-3 mt-5">

            <button type="button" id="student-previous" disabled
                    class="px-4 py-2 rounded-md bg-slate-100 text-slate-700 hover:bg-slate-200 disabled:opacity-50 disabled:cursor-not-allowed transition-colors">
                Previous
            </button>

            <span id="student-page" class="text-sm font-medium text-slate-600">
                Page 1
            </span>

            <button type="button" id="student-next"
                    class="px-4 py-2 rounded-md bg-slate-100 text-slate-700 hover:bg-slate-200 disabled:opacity-50 disabled:cursor-not-allowed transition-colors">
                Next
            </button>

        </div>
    </div>

    <script>
        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;
        const searchInput = document.querySelector('#student-search');

        async function loadStudents(page = 1) {
            if (studentController) {
                studentController.abort();
            }

            studentController = new AbortController();
            const search = document.querySelector('#student-search').value;

            const params = new URLSearchParams({
                search: search,
                page: page
            });

            try {
                const response = await fetch(
                    `{{ route('students.data') }}?${params}`,
                    { signal: studentController.signal }
                );

                if (!response.ok) {
                    throw new Error('Failed to fetch students');
                }

                const data = await response.json();

                document.querySelector("#student-table-body").innerHTML = renderStudents(data);
                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;

                updateStudentPagination(
                    currentStudentPage,
                    lastStudentPage
                );

            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                console.error('Student loading error:', error);
            }
        }

        function renderStudents(data) {
            let studentTableRows = '';

            if (data.students.length === 0) {
                studentTableRows = `
                    <tr class="border-b border-slate-200">
                        <td colspan="5" class="px-4 py-8 text-center text-slate-500">
                            No students found.
                        </td>
                    </tr>
                `;
                return studentTableRows;
            }

            data.students.forEach(student => {
                studentTableRows += `
                    <tr class="border-b border-slate-200 odd:bg-white even:bg-slate-50 hover:bg-blue-50 transition-colors">
                        <td class="px-4 py-3 whitespace-nowrap text-slate-600">${student.id}</td>
                        <td class="px-4 py-3 font-medium text-slate-800">${student.name}</td>
                        <td class="px-4 py-3 text-slate-600">${student.email}</td>
                        <td class="px-4 py-3 whitespace-nowrap text-slate-600">${student.phone}</td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            <div class="flex items-center gap-3">
                                <a href="/students/${student.id}" class="font-medium text-blue-700 hover:text-blue-900 hover:underline">View</a>
                                <a href="/students/${student.id}/edit" class="font-medium text-slate-700 hover:text-slate-900 hover:underline">Edit</a>
                            </div>
                        </td>
                    </tr>
                `;
            });

            return studentTableRows;
        }

        function updateStudentPagination(currentStudentPage, lastStudentPage) {
            const previousButton =
                document.querySelector("#student-previous");

            const nextButton =
                document.querySelector("#student-next");

            const pageLabel =
                document.querySelector("#student-page");

            previousButton.disabled = currentStudentPage === 1;
            nextButton.disabled = currentStudentPage === lastStudentPage;

            pageLabel.textContent = `Page ${currentStudentPage}`;
        }

        document.addEventListener("DOMContentLoaded", function () {
            loadStudents(1);
        });

        document
            .querySelector("#student-next")
            .addEventListener("click", function () {
                if (currentStudentPage < lastStudentPage) {
                    loadStudents(currentStudentPage + 1);
                }
            });

        document
            .querySelector("#student-previous")
            .addEventListener("click", function () {
                if (currentStudentPage > 1) {
                    loadStudents(currentStudentPage - 1);
                }
            });

        let searchTimeout;

        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);

            searchTimeout = setTimeout(() => {
                loadStudents(1);
            }, 300);
        });
    </script>

</x-layouts.app>
