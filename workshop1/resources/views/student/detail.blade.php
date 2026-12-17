
<x-layouts.app title="Student Details">

    <div class="mx-auto max-w-3xl space-y-6">

        <div>
            <h1 class="text-2xl font-bold text-gray-800">Student Details</h1>
        </div>

        <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">

            <div class="border-b border-gray-100 bg-teal-50 px-6 py-4">
                <h2 class="font-semibold text-teal-800">
                    {{ $student->name }}
                </h2>
            </div>

            <div class="divide-y divide-gray-100 px-6">

                <div class="py-4 sm:flex">
                    <p class="w-40 text-sm font-medium text-gray-500">ID</p>
                    <p class="mt-1 text-sm text-gray-800 sm:mt-0">{{ $student->id }}</p>
                </div>

                <div class="py-4 sm:flex">
                    <p class="w-40 text-sm font-medium text-gray-500">Name</p>
                    <p class="mt-1 text-sm text-gray-800 sm:mt-0">{{ $student->name }}</p>
                </div>

                <div class="py-4 sm:flex">
                    <p class="w-40 text-sm font-medium text-gray-500">Email</p>
                    <p class="mt-1 break-all text-sm text-gray-800 sm:mt-0">{{ $student->email }}</p>
                </div>

                <div class="py-4 sm:flex">
                    <p class="w-40 text-sm font-medium text-gray-500">Course</p>
                    <p class="mt-1 text-sm text-gray-800 sm:mt-0">{{ $student->course }}</p>
                </div>

                <div class="py-4 sm:flex">
                    <p class="w-40 text-sm font-medium text-gray-500">Phone</p>
                    <p class="mt-1 text-sm text-gray-800 sm:mt-0">{{ $student->phone }}</p>
                </div>

                <div class="py-4 sm:flex">
                    <p class="w-40 text-sm font-medium text-gray-500">Address</p>
                    <p class="mt-1 whitespace-pre-line text-sm text-gray-800 sm:mt-0">{{ $student->address }}</p>
                </div>

                <div class="py-4 sm:flex">
                    <p class="w-40 text-sm font-medium text-gray-500">Date of Birth</p>
                    <p class="mt-1 text-sm text-gray-800 sm:mt-0">
                        {{ $student->date_of_birth?->format('d M Y') ?? 'Not available' }}
                    </p>
                </div>

                <div class="py-4 sm:flex">
                    <p class="w-40 text-sm font-medium text-gray-500">Age</p>
                    <p class="mt-1 text-sm text-gray-800 sm:mt-0">
                        {{ $student->age ?? 'Not available' }}
                    </p>
                </div>

            </div>

            <div class="flex flex-wrap gap-3 border-t border-gray-100 bg-gray-50 px-6 py-4">

                <a href="{{ route('students.edit', $student) }}"
                    class="rounded-md bg-teal-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-teal-700">
                    Edit Student
                </a>

                <a href="{{ route('students.index') }}"
                    class="rounded-md border border-gray-300 bg-white px-5 py-2.5 text-sm font-medium text-gray-600 hover:bg-gray-50">
                    Back to Students
                </a>

            </div>

        </div>
    </div>

</x-layouts.app>
