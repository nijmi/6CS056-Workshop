<?php

namespace App\Http\Controllers;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    // Display student page
    public function index()
    {
        // Students will be loaded using Fetch API
        return view('student.list');
    }

    // Load students using Fetch API with search and pagination
    public function data(Request $request)
    {
        // Get search term
        $search = $request->input('search', '');

        // Get requested page
        $page = max(1, (int) $request->input('page', 1));

        // Students per page
        $perPage = 10;

        // Create student query
        $query = Student::query();

        // Apply search condition
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', '%' . $search . '%')
                  ->orWhere('email', 'LIKE', '%' . $search . '%')
                  ->orWhere('course', 'LIKE', '%' . $search . '%')
                  ->orWhere('phone', 'LIKE', '%' . $search . '%');
            });
        }

        // Get total number of students
        $totalStudents = $query->count();

        // Calculate last page
        $lastPage = max(1, (int) ceil($totalStudents / $perPage));

        // Make sure requested page is valid
        $page = min($page, $lastPage);

        // Get students for current page
        $students = $query
            ->latest()
            ->skip(($page - 1) * $perPage)
            ->take($perPage)
            ->get();

        // Return JSON response
        return response()->json([
            'students' => $students,
            'current_page' => $page,
            'last_page' => $lastPage,
        ]);
    }

    // Show create student form
    public function create()
    {
        return view('student.create');
    }

    // Save new student
    public function store(Request $request)
    {
        $student = Student::create(
            $request->validate($this->rules())
        );

        return redirect()
            ->route('students.index')
            ->with('success', "Student {$student->name} created successfully!");
    }

    // Show student details
    public function show(Student $student)
    {
        return view('student.detail', [
            'student' => $student,
        ]);
    }

    // Show edit student form
    public function edit(Student $student)
    {
        return view('student.edit', [
            'student' => $student,
        ]);
    }

    // Update student
    public function update(Request $request, Student $student)
    {
        $student->update(
            $request->validate($this->rules($student))
        );

        return redirect()
            ->route('students.show', $student)
            ->with('success', 'Student updated successfully!');
    }

    // Delete student
    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()
            ->route('students.index')
            ->with('success', 'Student deleted successfully!');
    }

    // Shared validation rules
    private function rules(?Student $student = null): array
    {
        return [
            'name' => 'required|string|max:255',

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('students')->ignore($student?->id),
            ],

            'course' => 'required|string|max:255',

            'phone' => 'required|string|max:20',

            'address' => 'required|string|max:255',

            'date_of_birth' => 'required|date',
        ];
    }
}
