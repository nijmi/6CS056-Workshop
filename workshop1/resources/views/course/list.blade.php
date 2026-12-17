
@extends('layouts.app')

@section('content')

<div class="space-y-6">

    <!-- Page Heading -->
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Courses</h1>
        </div>

        <a href="{{ route('courses.create') }}"
           class="inline-flex items-center justify-center rounded-md bg-teal-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-teal-700">
            + Create Course
        </a>
    </div>

    <!-- Course Search -->
    <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm">

        <label for="course-search"
               class="mb-2 block text-sm font-semibold text-gray-700">
            Search Courses
        </label>

        <input
            type="search"
            id="course-search"
            placeholder="Search by course name..."
            class="w-full rounded-md border border-gray-300 px-4 py-2.5 text-sm outline-none focus:border-teal-600 focus:ring-2 focus:ring-teal-100 sm:max-w-md"
        >

    </div>

    <!-- Course Table -->
    <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">

        <div class="border-b border-gray-200 px-5 py-4">
            <h2 class="font-semibold text-gray-800">Course Records</h2>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full min-w-[750px] text-left text-sm">

                <thead class="bg-teal-50 text-xs uppercase tracking-wide text-teal-800">
                    <tr>
                        <th class="px-5 py-4">ID</th>
                        <th class="px-5 py-4">Course Name</th>
                        <th class="px-5 py-4">Duration</th>
                        <th class="px-5 py-4">Fee</th>
                        <th class="px-5 py-4">Difficulty</th>
                        <th class="px-5 py-4">Actions</th>
                    </tr>
                </thead>

                <tbody id="course-results" class="divide-y divide-gray-100">

                    @forelse($courses as $course)

                        <tr class="hover:bg-gray-50">

                            <td class="px-5 py-4 text-gray-500">
                                {{ $course->id }}
                            </td>

                            <td class="px-5 py-4 font-medium text-gray-800">
                                {{ $course->name }}
                            </td>

                            <td class="px-5 py-4 text-gray-600">
                                {{ $course->duration }}
                            </td>

                            <td class="px-5 py-4 font-medium text-gray-700">
                                Rs. {{ number_format($course->fee, 2) }}
                            </td>

                            <td class="px-5 py-4">
                                <span class="inline-block rounded-full bg-teal-50 px-3 py-1 text-xs font-medium text-teal-700">
                                    {{ $course->difficulty }}
                                </span>
                            </td>

                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">

                                    <a href="{{ route('courses.show', $course->id) }}"
                                       class="font-medium text-teal-700 hover:underline">
                                        View
                                    </a>

                                    <a href="{{ route('courses.edit', $course->id) }}"
                                       class="font-medium text-blue-600 hover:underline">
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('courses.destroy', $course->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this course?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="font-medium text-red-600 hover:underline">
                                            Delete
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="px-5 py-8 text-center text-gray-500">
                                No courses found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>
    </div>

</div>


<script>

const searchInput = document.querySelector('#course-search');
const courseResults = document.querySelector('#course-results');

let searchTimeout;
let courseController = null;


// Search courses
async function searchCourses(search) {

    if (courseController) {
        courseController.abort();
    }

    courseController = new AbortController();

    const params = new URLSearchParams({
        search: search
    });

    const url = `{{ route('courses.search') }}?${params}`;

    try {

        const response = await fetch(url, {
            signal: courseController.signal,
            headers: {
                'Accept': 'application/json'
            }
        });

        if (!response.ok) {
            throw new Error('Search failed');
        }

        const courses = await response.json();

        if (courses.length === 0) {

            courseResults.innerHTML = `
                <tr>
                    <td colspan="6" class="px-5 py-8 text-center text-gray-500">
                        No courses found.
                    </td>
                </tr>
            `;

            return;
        }

        courseResults.innerHTML = courses
            .map(course => buildTableRow(course))
            .join('');

    } catch (error) {

        if (error.name === 'AbortError') {
            return;
        }

        console.error(error);

        courseResults.innerHTML = `
            <tr>
                <td colspan="6" class="px-5 py-8 text-center text-red-600">
                    Something went wrong.
                </td>
            </tr>
        `;
    }
}


// Build course row
function buildTableRow(course) {

    const escapeHTML = value =>
        String(value ?? '').replace(/[&<>"']/g, char => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        })[char]);

    const csrfToken = document.querySelector(
        'meta[name="csrf-token"]'
    )?.getAttribute('content') || '';

    const id = encodeURIComponent(course.id);

    return `
        <tr class="hover:bg-gray-50">

            <td class="px-5 py-4 text-gray-500">
                ${escapeHTML(course.id)}
            </td>

            <td class="px-5 py-4 font-medium text-gray-800">
                ${escapeHTML(course.name)}
            </td>

            <td class="px-5 py-4 text-gray-600">
                ${escapeHTML(course.duration)}
            </td>

            <td class="px-5 py-4 font-medium text-gray-700">
                Rs. ${Number(course.fee).toFixed(2)}
            </td>

            <td class="px-5 py-4">
                <span class="inline-block rounded-full bg-teal-50 px-3 py-1 text-xs font-medium text-teal-700">
                    ${escapeHTML(course.difficulty)}
                </span>
            </td>

            <td class="px-5 py-4">
                <div class="flex items-center gap-3">

                    <a href="/courses/${id}"
                       class="font-medium text-teal-700 hover:underline">
                        View
                    </a>

                    <a href="/courses/${id}/edit"
                       class="font-medium text-blue-600 hover:underline">
                        Edit
                    </a>

                    <form
                        action="/courses/${id}"
                        method="POST"
                        onsubmit="return confirm('Are you sure you want to delete this course?')"
                    >
                        <input type="hidden"
                            name="_token"
                            value="${escapeHTML(csrfToken)}">

                        <input type="hidden"
                            name="_method"
                            value="DELETE">

                        <button type="submit"
                                class="font-medium text-red-600 hover:underline">
                            Delete
                        </button>
                    </form>

                </div>
            </td>

        </tr>
    `;
}


// Debouncing
searchInput.addEventListener('input', function() {

    clearTimeout(searchTimeout);

    searchTimeout = setTimeout(() => {
        searchCourses(this.value);
    }, 300);

});

</script>

@endsection
