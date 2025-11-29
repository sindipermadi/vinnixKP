<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    // List semua course (untuk admin)
    public function index()
    {
        $courses = Course::with('mentor')->latest()->paginate(10);

        return view('courses.index', compact('courses'));
    }

    // Detail 1 course
    public function show(Course $course)
    {
        $course->load('mentor', 'students');

        return view('courses.show', compact('course'));
    }

    // Student enroll
    public function enroll(Request $request, Course $course)
    {
        $user = auth()->user();

        if (!$user->isStudent()) {
            abort(403, 'Only students can enroll courses.');
        }

        if ($user->coursesEnrolled()->where('course_id', $course->id)->exists()) {
            return back()->with('error', 'Kamu sudah terdaftar di course ini.');
        }

        $user->coursesEnrolled()->attach($course->id, [
            'status' => 'enrolled'
        ]);

        return back()->with('success', 'Berhasil mendaftar course!');
    }
}
