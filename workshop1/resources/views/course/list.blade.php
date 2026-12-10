
@extends('layouts.app')

@section('content')

<div class="container">

    <h1>Courses</h1>

    <a href="{{ route('courses.create') }}">
        Create Course
    </a>

    <br><br>

    <!-- Course Search -->
    <div class="form-group">

        <label for="course-search">Search Courses</label>

        <input
            type="search"
            id="course-search"
            placeholder="Search by course name..."
        >

    </div>

    <br>

    <!-- Course Table -->
    <table border="1" cellpadding="10" width="100%">

        <thead>
            <tr>
                <th>ID</th>
                <th>Course Name</th>
                <th>Duration</th>
                <th>Fee</th>
                <th>Difficulty</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody id="course-results">

            @forelse($courses as $course)

                <tr>
                    <td>{{ $course->id }}</td>
                    <td>{{ $course->name }}</td>
                    <td>{{ $course->duration }}</td>
                    <td>Rs. {{ number_format($course->fee, 2) }}</td>
                    <td>{{ $course->difficulty }}</td>

                    <td>
                        <a href="{{ route('courses.show', $course->id) }}">
                            View
                        </a>

                        <a href="{{ route('courses.edit', $course->id) }}">
                            Edit
                        </a>

                        <form
                            action="{{ route('courses.destroy', $course->id) }}"
                            method="POST"
                            style="display:inline"
                            onsubmit="return confirm('Are you sure you want to delete this course?')"
                        >
                            @csrf
                            @method('DELETE')

                            <button type="submit">Delete</button>
                        </form>
                    </td>
                </tr>

            @empty

                <tr>
                    <td colspan="6">No courses found.</td>
                </tr>

            @endforelse

        </tbody>

    </table>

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
                    <td colspan="6">No courses found.</td>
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
                <td colspan="6">Something went wrong.</td>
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
        <tr>
            <td>${escapeHTML(course.id)}</td>
            <td>${escapeHTML(course.name)}</td>
            <td>${escapeHTML(course.duration)}</td>
            <td>Rs. ${Number(course.fee).toFixed(2)}</td>
            <td>${escapeHTML(course.difficulty)}</td>

            <td>
                <a href="/courses/${id}">View</a>

                <a href="/courses/${id}/edit">Edit</a>

                <form
                    action="/courses/${id}"
                    method="POST"
                    style="display:inline"
                >
                    <input type="hidden"
                        name="_token"
                        value="${escapeHTML(csrfToken)}">

                    <input type="hidden"
                        name="_method"
                        value="DELETE">

                    <button type="submit">Delete</button>
                </form>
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
