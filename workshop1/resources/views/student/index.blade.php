@extends('layouts.app')

@section('content')

<div class="container">

    <h1>Students</h1>

    <a href="{{ route('students.create') }}">
        Create Student
    </a>

    <br><br>

    <!-- Search -->
    <div class="form-group">

        <label for="student-search">Search Students</label>

        <input
            type="search"
            id="student-search"
            placeholder="Search students..."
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

            <!-- Students will be loaded using Fetch API -->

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

        <span id="student-page">
            Page 1
        </span>

        <button
            type="button"
            id="student-next"
            disabled
        >
            Next
        </button>

    </div>

</div>

@endsection