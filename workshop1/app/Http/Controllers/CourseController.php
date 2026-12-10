<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    // Display all courses
    public function index()
    {
        $courses = Course::latest()->get();

        return view('course.list', [
            'courses' => $courses,
        ]);
    }

    // Show create course form
    public function create()
    {
        return view('course.create');
    }

    // Save new course
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'duration' => 'required|string|max:255',
            'fee' => 'required|numeric|min:0',
            'difficulty' => 'required|string|max:255',
        ]);

        $course = Course::create($validated);

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course created successfully!');
    }

    // Show course details
    public function show(Course $course)
    {
        return view('course.detail', [
            'course' => $course,
        ]);
    }

    // Show edit form
    public function edit(Course $course)
    {
        return view('course.edit', [
            'course' => $course,
        ]);
    }

    // Update course
    public function update(Request $request, Course $course)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'duration' => 'required|string|max:255',
            'fee' => 'required|numeric|min:0',
            'difficulty' => 'required|string|max:255',
        ]);

        $course->update($validated);

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course updated successfully!');
    }

    // Delete course
    public function destroy(Course $course)
    {
        $course->delete();

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course deleted successfully!');
    }

    // Search courses using Fetch API
    public function search(Request $request)
    {
        $search = $request->input('search', '');

        $courses = Course::where(
            'name',
            'LIKE',
            '%' . $search . '%'
        )
        ->latest()
        ->get();

        return response()->json($courses);
    }
}
