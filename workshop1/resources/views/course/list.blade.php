<x-layouts.app title="Courses">

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-800">Courses</h1>
        <p class="mt-1 text-sm text-slate-500">
            Manage and view all available courses.
        </p>
    </div>

    <a href="{{ route('courses.create') }}"
       class="inline-block px-4 py-2 rounded-md bg-blue-700 text-white hover:bg-blue-800 transition-colors">
        Create Course
    </a>

    <div class="bg-white border border-slate-200 rounded-lg shadow-sm p-4 mt-5">

        <div class="mb-5">
            <label for="course-search"
                   class="block text-sm font-medium text-slate-700 mb-1">
                Search Courses
            </label>

            <input
                type="search"
                id="course-search"
                placeholder="Search by course name..."
                class="w-full px-3 py-2 border border-slate-300 rounded-md bg-slate-50 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"
            >
        </div>

        <div class="overflow-x-auto rounded-lg border border-slate-200">
            <table class="w-full min-w-[600px] text-sm text-left">

                <thead class="bg-slate-800 text-white">
                    <tr>
                        <th class="px-4 py-3 font-semibold whitespace-nowrap">ID</th>
                        <th class="px-4 py-3 font-semibold whitespace-nowrap">Name</th>
                        <th class="px-4 py-3 font-semibold whitespace-nowrap">Duration</th>
                        <th class="px-4 py-3 font-semibold whitespace-nowrap">Fee</th>
                        <th class="px-4 py-3 font-semibold whitespace-nowrap">Difficulty</th>
                        <th class="px-4 py-3 font-semibold whitespace-nowrap">Active</th>
                        <th class="px-4 py-3 font-semibold whitespace-nowrap">Actions</th>
                    </tr>
                </thead>

                <tbody id="course-results">
                    @forelse($courses as $course)
                        <tr class="border-b border-slate-200 odd:bg-white even:bg-slate-50 hover:bg-blue-50 transition-colors">
                            <td class="px-4 py-3 whitespace-nowrap text-slate-600">{{ $course->id }}</td>
                            <td class="px-4 py-3 font-medium text-slate-800">{{ $course->name }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-slate-600">{{ $course->duration }} weeks</td>
                            <td class="px-4 py-3 whitespace-nowrap text-slate-600">{{ number_format($course->fee, 2) }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $course->difficulty }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $course->is_active ? 'Yes' : 'No' }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <div class="flex items-center gap-3">
                                    <a href="{{ route('courses.show', $course) }}"
                                       class="font-medium text-blue-700 hover:text-blue-900 hover:underline">View</a>

                                    <a href="{{ route('courses.edit', $course) }}"
                                       class="font-medium text-slate-700 hover:text-slate-900 hover:underline">Edit</a>

                                    <x-delete-form :action="route('courses.destroy', $course)" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr class="border-b border-slate-200">
                            <td colspan="7" class="px-4 py-3 text-center text-slate-500">
                                No courses found.
                            </td>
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

        async function searchCourses(search) {
            if (courseController) {
                courseController.abort();
            }

            courseController = new AbortController();

            try {
                const params = new URLSearchParams({
                    search: search
                });

                const response = await fetch(
                    `{{ route('courses.search') }}?${params}`,
                    {
                        signal: courseController.signal
                    }
                );

                if (!response.ok) {
                    throw new Error('Failed to fetch courses');
                }

                const courses = await response.json();

                courseResults.innerHTML = '';

                if (courses.length === 0) {
                    courseResults.innerHTML = `
                        <tr class="border-b border-slate-200">
                            <td colspan="7" class="px-4 py-3 text-center text-slate-500">
                                No courses found.
                            </td>
                        </tr>
                    `;
                    return;
                }

                courses.forEach(course => {
                    courseResults.innerHTML += buildTableRow(course);
                });

            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                console.error('Course search error:', error);

                courseResults.innerHTML = `
                    <tr class="border-b border-slate-200">
                        <td colspan="7" class="px-4 py-3 text-center text-slate-500">
                            Something went wrong. Please try again.
                        </td>
                    </tr>
                `;
            }
        }

        let searchTimeout;

        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);

            searchTimeout = setTimeout(() => {
                searchCourses(this.value);
            }, 300);
        });

        function buildTableRow(course) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

            return `
                <tr class="border-b border-slate-200 odd:bg-white even:bg-slate-50 hover:bg-blue-50 transition-colors">
                    <td class="px-4 py-3 whitespace-nowrap text-slate-600">${course.id}</td>
                    <td class="px-4 py-3 font-medium text-slate-800">${course.name}</td>
                    <td class="px-4 py-3 whitespace-nowrap text-slate-600">${course.duration} weeks</td>
                    <td class="px-4 py-3 whitespace-nowrap text-slate-600">Rs. ${Number(course.fee).toFixed(2)}</td>
                    <td class="px-4 py-3 text-slate-600">${course.difficulty}</td>
                    <td class="px-4 py-3 text-slate-600">${course.is_active ? 'Yes' : 'No'}</td>
                    <td class="px-4 py-3 whitespace-nowrap">
                        <div class="flex items-center gap-3">
                            <a href="/courses/${course.id}" class="font-medium text-blue-700 hover:text-blue-900 hover:underline">View</a>
                            <a href="/courses/${course.id}/edit" class="font-medium text-slate-700 hover:text-slate-900 hover:underline">Edit</a>

                            <form action="/courses/${course.id}" method="POST"
                                class="inline-form"
                                onsubmit="return confirm('Are you sure you want to delete this record?')">
                                <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                                <input type="hidden" name="_method" value="DELETE">

                                <button type="submit"
                                    class="px-4 py-2 rounded-md bg-red-600 text-white hover:bg-red-700 cursor-pointer">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            `;
        }
    </script>

</x-layouts.app>
