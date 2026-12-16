<x-layouts.app title="Edit Course">
    <div class="mx-auto w-full max-w-2xl rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
        <h1 class="mb-6 text-2xl font-bold text-gray-900">Edit Course</h1>
        <form action="{{ route('courses.update', $course) }}" method="POST" class="space-y-1">
            @csrf
            @method('PUT')
            @include('course._form')
            <div class="flex flex-col-reverse gap-3 pt-2 sm:flex-row sm:items-center">
                <button type="submit" class="cursor-pointer rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">Update Course</button>
                <a href="{{ route('courses.show', $course) }}" class="rounded-md border border-gray-300 px-4 py-2 text-center text-sm font-semibold text-gray-700 hover:bg-gray-50">Cancel</a>
            </div>
        </form>
    </div>
</x-layouts.app>