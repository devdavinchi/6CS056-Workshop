<x-layouts.app title="Create Student">
    <div class="w-full max-w-xl mx-auto bg-white border border-gray-200 rounded-lg shadow-sm p-6">
        <h1 class="text-2xl font-bold text-gray-900 mb-6">Create Student</h1>

        <form action="{{ route('students.store') }}" method="POST" class="space-y-4">
            @csrf
            <x-students.form :student="new \App\Models\Student()" />

            <div class="flex flex-wrap items-center gap-3 pt-2">
                <button type="submit"
                        class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-xs hover:bg-blue-700 cursor-pointer transition">
                    Create Student
                </button>
                <a href="{{ route('students.index') }}"
                   class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 transition">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</x-layouts.app>
