<x-layouts.app title="Create Course">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Create Course</h1>

    <div class="w-full max-w-2xl mx-auto bg-white p-6 border border-gray-200 rounded-lg shadow-sm">
        <form action="{{ route('courses.store') }}" method="POST">
            @csrf

            @include('course._form')

            <div class="flex flex-wrap gap-3 mt-6">
                <button type="submit"
                        class="px-4 py-2 rounded-md bg-blue-600 text-white hover:bg-blue-700 cursor-pointer">
                    Create Course
                </button>

                <a href="{{ route('courses.index') }}"
                   class="inline-block px-4 py-2 rounded-md bg-gray-200 text-gray-800 hover:bg-gray-300">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</x-layouts.app>