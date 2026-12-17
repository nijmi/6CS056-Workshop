
<x-layouts.app title="Create Course">

    <div class="mx-auto max-w-3xl space-y-6">

        <!-- Page Heading -->
        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Create New Course
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                Enter the details below to add a new course.
            </p>
        </div>

        <!-- Create Course Form -->
        <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm sm:p-8">

            <form action="{{ route('courses.store') }}" method="POST" class="space-y-6">

                @csrf

                @include('course._form')

                <!-- Buttons -->
                <div class="flex flex-wrap items-center gap-3 border-t border-gray-100 pt-5">

                    <button
                        type="submit"
                        class="rounded-md bg-teal-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-teal-700 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:ring-offset-2"
                    >
                        Create Course
                    </button>

                    <a
                        href="{{ route('courses.index') }}"
                        class="rounded-md border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-600 hover:bg-gray-50"
                    >
                        Cancel
                    </a>

                </div>

            </form>

        </div>

    </div>

</x-layouts.app>
