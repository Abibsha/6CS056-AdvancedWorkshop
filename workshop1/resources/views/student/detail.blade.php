<x-layouts.app title="Student Details">

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Student Details</h1>
        <p class="mt-1 text-sm text-gray-500">
            View the information about this student.
        </p>
    </div>

    <div class="w-full max-w-3xl bg-white border rounded-lg shadow-sm p-6">

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

            <div class="space-y-1">
                <p class="text-sm text-gray-500">ID</p>
                <p class="font-semibold text-gray-900">{{ $student->id }}</p>
            </div>

            <div class="space-y-1">
                <p class="text-sm text-gray-500">Name</p>
                <p class="font-semibold text-gray-900">{{ $student->name }}</p>
            </div>

            <div class="space-y-1">
                <p class="text-sm text-gray-500">Email</p>
                <p class="font-semibold text-gray-900">{{ $student->email }}</p>
            </div>

            <div class="space-y-1">
                <p class="text-sm text-gray-500">Phone</p>
                <p class="font-semibold text-gray-900">{{ $student->phone }}</p>
            </div>

            <div class="space-y-1">
                <p class="text-sm text-gray-500">Address</p>
                <p class="font-semibold text-gray-900">{{ $student->address }}</p>
            </div>

            <div class="space-y-1">
                <p class="text-sm text-gray-500">Date of Birth</p>
                <p class="font-semibold text-gray-900">
                    {{ $student->date_of_birth?->format('d M Y') }}
                </p>
            </div>

            <div class="space-y-1">
                <p class="text-sm text-gray-500">Age</p>
                <p class="font-semibold text-gray-900">
                    {{ $student->age ?? 'Not available' }}
                </p>
            </div>

        </div>

        <div class="flex flex-wrap gap-3 mt-6">

            <a href="{{ route('students.edit', $student) }}"
               class="inline-block px-4 py-2 rounded-md bg-blue-600 text-white hover:bg-blue-700">
                Edit Student
            </a>

            <a href="{{ route('students.index') }}"
               class="inline-block px-4 py-2 rounded-md bg-gray-200 text-gray-800 hover:bg-gray-300">
                Back to Students
            </a>

        </div>

    </div>

</x-layouts.app>
