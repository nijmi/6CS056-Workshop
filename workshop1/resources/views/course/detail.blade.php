
<x-layouts.app title="Course Details">

    <div class="mx-auto max-w-3xl space-y-6">

        <div>
            <h1 class="text-2xl font-bold text-gray-800">Course Details</h1>
            <p class="mt-1 text-sm text-gray-500">
                View the information for this course.
            </p>
        </div>

        <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">

            <div class="border-b border-gray-100 bg-teal-50 px-6 py-4">
                <h2 class="font-semibold text-teal-800">
                    {{ $course->name }}
                </h2>
            </div>

            <div class="divide-y divide-gray-100 px-6">

                <div class="py-4 sm:flex">
                    <p class="w-40 text-sm font-medium text-gray-500">ID</p>
                    <p class="mt-1 text-sm text-gray-800 sm:mt-0">{{ $course->id }}</p>
                </div>

                <div class="py-4 sm:flex">
                    <p class="w-40 text-sm font-medium text-gray-500">Name</p>
                    <p class="mt-1 text-sm text-gray-800 sm:mt-0">{{ $course->name }}</p>
                </div>

                <div class="py-4 sm:flex">
                    <p class="w-40 text-sm font-medium text-gray-500">Description</p>
                    <p class="mt-1 whitespace-pre-line text-sm text-gray-800 sm:mt-0">{{ $course->description ?: 'No description available' }}</p>
                </div>

                <div class="py-4 sm:flex">
                    <p class="w-40 text-sm font-medium text-gray-500">Duration</p>
                    <p class="mt-1 text-sm text-gray-800 sm:mt-0">{{ $course->duration }} weeks</p>
                </div>

                <div class="py-4 sm:flex">
                    <p class="w-40 text-sm font-medium text-gray-500">Fee</p>
                    <p class="mt-1 text-sm text-gray-800 sm:mt-0">${{ number_format($course->fee, 2) }}</p>
                </div>

                <div class="py-4 sm:flex">
                    <p class="w-40 text-sm font-medium text-gray-500">Difficulty</p>
                    <p class="mt-1 text-sm capitalize text-gray-800 sm:mt-0">{{ $course->difficulty }}</p>
                </div>

                <div class="py-4 sm:flex">
                    <p class="w-40 text-sm font-medium text-gray-500">Status</p>
                    <p class="mt-1 sm:mt-0">
                        @if($course->is_active)
                            <span class="rounded-full bg-teal-100 px-3 py-1 text-xs font-medium text-teal-700">Active</span>
                        @else
                            <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-600">Inactive</span>
                        @endif
                    </p>
                </div>

            </div>

            <div class="flex flex-wrap gap-3 border-t border-gray-100 bg-gray-50 px-6 py-4">

                <a href="{{ route('courses.edit', $course) }}"
                    class="rounded-md bg-teal-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-teal-700">
                    Edit Course
                </a>

                <a href="{{ route('courses.index') }}"
                    class="rounded-md border border-gray-300 bg-white px-5 py-2.5 text-sm font-medium text-gray-600 hover:bg-gray-50">
                    Back to Courses
                </a>

            </div>

        </div>
    </div>

</x-layouts.app>
