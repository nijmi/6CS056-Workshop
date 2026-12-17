
@extends('layouts.app')

@section('title', 'Students')

@section('content')

<div class="space-y-6">

    <!-- Page Heading -->
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Students</h1>
        
        </div>

        <a href="{{ route('students.create') }}"
           class="inline-flex items-center justify-center rounded-md bg-teal-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-teal-700">
            + Create Student
        </a>
    </div>

    <!-- Student Search -->
    <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm">

        <label for="student-search"
               class="mb-2 block text-sm font-semibold text-gray-700">
            Search Students
        </label>

        <input
            type="search"
            id="student-search"
            placeholder="Search by name, email, course or phone..."
            class="w-full rounded-md border border-gray-300 px-4 py-2.5 text-sm outline-none focus:border-teal-600 focus:ring-2 focus:ring-teal-100 sm:max-w-lg"
        >


    </div>

    <!-- Student Table -->
    <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">

        <div class="border-b border-gray-200 px-5 py-4">
            <h2 class="font-semibold text-gray-800">Student Records</h2>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full min-w-[650px] text-left text-sm">

                <thead class="bg-teal-50 text-xs uppercase tracking-wide text-teal-800">
                    <tr>
                        <th class="px-5 py-4">ID</th>
                        <th class="px-5 py-4">Name</th>
                        <th class="px-5 py-4">Email</th>
                        <th class="px-5 py-4">Phone</th>
                        <th class="px-5 py-4">Actions</th>
                    </tr>
                </thead>

                <tbody id="student-table-body" class="divide-y divide-gray-100">
                    <tr>
                        <td colspan="5" class="px-5 py-8 text-center text-gray-500">
                            Loading students...
                        </td>
                    </tr>
                </tbody>

            </table>

        </div>

        <!-- Pagination -->
        <div id="student-pagination"
             class="flex flex-col gap-3 border-t border-gray-200 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">

            <span id="student-page" class="text-sm text-gray-500">
                Page 1
            </span>

            <div class="flex items-center gap-2">

                <button
                    type="button"
                    id="student-previous"
                    disabled
                    class="rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-600 hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-40"
                >
                    Previous
                </button>

                <button
                    type="button"
                    id="student-next"
                    disabled
                    class="rounded-md border border-teal-600 bg-teal-600 px-4 py-2 text-sm font-medium text-white hover:bg-teal-700 disabled:cursor-not-allowed disabled:opacity-40"
                >
                    Next
                </button>

            </div>

        </div>

    </div>

</div>


<script>

// HTML elements
const studentTableBody =
    document.querySelector('#student-table-body');

const studentSearch =
    document.querySelector('#student-search');

const previousButton =
    document.querySelector('#student-previous');

const nextButton =
    document.querySelector('#student-next');


// CSRF token
const csrfToken = document.querySelector(
    'meta[name="csrf-token"]'
)?.getAttribute('content');


// Pagination variables
let currentStudentPage = 1;
let lastStudentPage = 1;

let studentController = null;
let studentSearchTimeout = null;


// Load students
async function loadStudents(page = 1) {

    if (studentController) {
        studentController.abort();
    }

    studentController = new AbortController();

    const search = studentSearch.value;

    const params = new URLSearchParams({
        search: search,
        page: page
    });

    const url =
        `{{ route('students.data') }}?${params}`;

    try {

        const response = await fetch(url, {
            signal: studentController.signal,
            headers: {
                'Accept': 'application/json'
            }
        });

        if (!response.ok) {
            throw new Error('Unable to load students');
        }

        const data = await response.json();

        studentTableBody.innerHTML =
            renderStudents(data);

        currentStudentPage = data.current_page;
        lastStudentPage = data.last_page;

        updateStudentPagination(
            currentStudentPage,
            lastStudentPage
        );

    } catch (error) {

        if (error.name === 'AbortError') {
            return;
        }

        console.error(error);

        studentTableBody.innerHTML = `
            <tr>
                <td colspan="5" class="px-5 py-8 text-center text-red-600">
                    Something went wrong. Please try again.
                </td>
            </tr>
        `;
    }
}


// Escape HTML values
function escapeHTML(value) {

    return String(value ?? '').replace(/[&<>"']/g, char => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    })[char]);
}


// Render students
function renderStudents(data) {

    if (data.students.length === 0) {

        return `
            <tr>
                <td colspan="5" class="px-5 py-8 text-center text-gray-500">
                    No students found.
                </td>
            </tr>
        `;
    }

    let rows = '';

    data.students.forEach(student => {

        const id = encodeURIComponent(student.id);

        rows += `
            <tr class="hover:bg-gray-50">

                <td class="px-5 py-4 text-gray-500">
                    ${escapeHTML(student.id)}
                </td>

                <td class="px-5 py-4 font-medium text-gray-800">
                    ${escapeHTML(student.name)}
                </td>

                <td class="px-5 py-4 text-gray-600">
                    ${escapeHTML(student.email)}
                </td>

                <td class="px-5 py-4 text-gray-600">
                    ${escapeHTML(student.phone)}
                </td>

                <td class="px-5 py-4">
                    <div class="flex items-center gap-3">

                        <a href="/students/${id}"
                           class="font-medium text-teal-700 hover:underline">
                            View
                        </a>

                        <a href="/students/${id}/edit"
                           class="font-medium text-blue-600 hover:underline">
                            Edit
                        </a>

                        <form
                            action="/students/${id}"
                            method="POST"
                            onsubmit="return confirm('Are you sure you want to delete this student?')"
                        >

                            <input
                                type="hidden"
                                name="_token"
                                value="${escapeHTML(csrfToken)}"
                            >

                            <input
                                type="hidden"
                                name="_method"
                                value="DELETE"
                            >

                            <button type="submit"
                                    class="font-medium text-red-600 hover:underline">
                                Delete
                            </button>

                        </form>

                    </div>
                </td>

            </tr>
        `;
    });

    return rows;
}


// Update pagination
function updateStudentPagination(currentPage, lastPage) {

    previousButton.disabled = currentPage === 1;

    nextButton.disabled = currentPage >= lastPage;

    document.querySelector('#student-page').textContent =
        `Page ${currentPage} of ${lastPage}`;
}


// Initial loading
document.addEventListener('DOMContentLoaded', function() {

    loadStudents(1);

});


// Next button
nextButton.addEventListener('click', function() {

    if (currentStudentPage < lastStudentPage) {
        loadStudents(currentStudentPage + 1);
    }

});


// Previous button
previousButton.addEventListener('click', function() {

    if (currentStudentPage > 1) {
        loadStudents(currentStudentPage - 1);
    }

});


// Debounced search
studentSearch.addEventListener('input', function() {

    clearTimeout(studentSearchTimeout);

    studentSearchTimeout = setTimeout(() => {
        loadStudents(1);
    }, 300);

});

</script>

@endsection
