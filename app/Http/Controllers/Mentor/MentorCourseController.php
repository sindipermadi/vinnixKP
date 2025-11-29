<?php

namespace App\Http\Controllers\Mentor;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MentorCourseController extends Controller
{
    /**
     * List semua course yang diajar mentor ini.
     */
    public function index()
    {
        $mentor = Auth::user(); // user login (role = mentor)

        $courses = Course::withCount('students')
            ->where('mentor_id', $mentor->id)
            ->latest()
            ->get();

        return view('mentor.courses.index', compact('mentor', 'courses'));
    }

    /**
     * Detail 1 course + daftar student yang ikut.
     */
    public function show(Course $course)
    {
        // pastikan course ini memang milik mentor yg login
        if ($course->mentor_id !== Auth::id()) {
            abort(403, 'Kamu tidak berhak melihat course ini.');
        }

        $students = $course->students()->get();

        return view('mentor.courses.show', compact('course', 'students'));
    }
}
