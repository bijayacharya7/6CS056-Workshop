<x-layouts.app title="Home">
    <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm sm:p-8">
        <h1 class="text-2xl font-bold text-gray-900 sm:text-3xl">Training Institute Management System</h1>
        <p class="mt-3 text-gray-600">Manage students and courses.</p>
        <div class="mt-6 flex flex-col gap-3 sm:flex-row">
            <a class="rounded-md bg-blue-600 px-4 py-2 text-center text-sm font-semibold text-white hover:bg-blue-700" href="{{ route('students.index') }}">Manage Students</a>
            <a class="rounded-md bg-blue-600 px-4 py-2 text-center text-sm font-semibold text-white hover:bg-blue-700" href="{{ route('courses.index') }}">Manage Courses</a>
        </div>
    </div>
</x-layouts.app>
