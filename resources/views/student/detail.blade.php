<x-layouts.app title="Student Details">
    <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6">
        <h1 class="text-2xl font-bold text-gray-900 mb-6">Student Details</h1>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
            <div>
                <p class="text-sm font-medium text-gray-500">ID</p>
                <p class="mt-1 text-base font-medium text-gray-900">{{ $student->id }}</p>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500">Name</p>
                <p class="mt-1 text-base font-medium text-gray-900">{{ $student->name }}</p>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500">Email</p>
                <p class="mt-1 text-base font-medium text-gray-900">{{ $student->email }}</p>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500">Phone</p>
                <p class="mt-1 text-base font-medium text-gray-900">{{ $student->phone }}</p>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500">Date of Birth</p>
                <p class="mt-1 text-base font-medium text-gray-900">{{ $student->date_of_birth?->format('d M Y') ?? 'Not available' }}</p>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500">Age</p>
                <p class="mt-1 text-base font-medium text-gray-900">{{ $student->age ?? 'Not available' }}</p>
            </div>
            <div class="md:col-span-2">
                <p class="text-sm font-medium text-gray-500">Address</p>
                <p class="mt-1 text-base text-gray-900">{{ $student->address ?: 'Not available' }}</p>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-3 pt-4 border-t border-gray-200">
            <a href="{{ route('students.edit', $student) }}"
               class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-xs hover:bg-blue-700 transition">
                Edit Student
            </a>
            <a href="{{ route('students.index') }}"
               class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 transition">
                Back to Students
            </a>
        </div>
    </div>
</x-layouts.app>
