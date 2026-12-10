
@extends('layouts.app')

@section('title', 'Students')

@section('content')

<div class="container">

    <h1>Students</h1>

    <a href="{{ route('students.create') }}" class="btn">
        Create Student
    </a>

    <br><br>

    <!-- Student Search -->
    <div class="form-group">

        <label for="student-search">Search Students</label>

        <input
            type="search"
            id="student-search"
            placeholder="Search by name, email, course or phone..."
        >

    </div>

    <br>

    <!-- Student Table -->
    <table border="1" cellpadding="10" width="100%">

        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody id="student-table-body">
        </tbody>

    </table>

    <br>

    <!-- Pagination -->
    <div id="student-pagination">

        <button
            type="button"
            id="student-previous"
            disabled
        >
            Previous
        </button>

        <span id="student-page">Page 1</span>

        <button
            type="button"
            id="student-next"
            disabled
        >
            Next
        </button>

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
                <td colspan="5">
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
                <td colspan="5">No students found.</td>
            </tr>
        `;
    }

    let rows = '';

    data.students.forEach(student => {

        const id = encodeURIComponent(student.id);

        rows += `
            <tr>

                <td>${escapeHTML(student.id)}</td>

                <td>${escapeHTML(student.name)}</td>

                <td>${escapeHTML(student.email)}</td>

                <td>${escapeHTML(student.phone)}</td>

                <td>

                    <!-- View -->
                    <a href="/students/${id}">
                        View
                    </a>

                    <!-- Edit -->
                    <a href="/students/${id}/edit">
                        Edit
                    </a>

                    <!-- Delete -->
                    <form
                        action="/students/${id}"
                        method="POST"
                        style="display:inline;"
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

                        <button type="submit">
                            Delete
                        </button>

                    </form>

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
