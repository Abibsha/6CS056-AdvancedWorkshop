<x-layouts.app title="Course Details">

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Course Details</h1>
        <p class="mt-1 text-sm text-gray-500">
            View the information about this course.
        </p>
    </div>

    <div class="w-full max-w-3xl bg-white border rounded-lg shadow-sm p-6">

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

            <div class="space-y-1">
                <p class="text-sm text-gray-500">ID</p>
                <p class="font-semibold text-gray-900">{{ $course->id }}</p>
            </div>

            <div class="space-y-1">
                <p class="text-sm text-gray-500">Name</p>
                <p class="font-semibold text-gray-900">{{ $course->name }}</p>
            </div>

            <div class="space-y-1">
                <p class="text-sm text-gray-500">Description</p>
                <p class="font-semibold text-gray-900">{{ $course->description }}</p>
            </div>

            <div class="space-y-1">
                <p class="text-sm text-gray-500">Duration</p>
                <p class="font-semibold text-gray-900">{{ $course->duration }} weeks</p>
            </div>

            <div class="space-y-1">
                <p class="text-sm text-gray-500">Fee</p>
                <p class="font-semibold text-gray-900">{{ number_format($course->fee, 2) }}</p>
            </div>

            <div class="space-y-1">
                <p class="text-sm text-gray-500">Difficulty</p>
                <p class="font-semibold text-gray-900">{{ $course->difficulty }}</p>
            </div>

            <div class="space-y-1">
                <p class="text-sm text-gray-500">Active</p>
                <p class="font-semibold text-gray-900">{{ $course->is_active ? 'Yes' : 'No' }}</p>
            </div>

        </div>

        <div class="flex flex-wrap gap-3 mt-6">

            <a href="{{ route('courses.edit', $course) }}"
               class="inline-block px-4 py-2 rounded-md bg-blue-600 text-white hover:bg-blue-700">
                Edit Course
            </a>

            <a href="{{ route('courses.index') }}"
               class="inline-block px-4 py-2 rounded-md bg-gray-200 text-gray-800 hover:bg-gray-300">
                Back to Courses
            </a>

        </div>

    </div>

</x-layouts.app>
