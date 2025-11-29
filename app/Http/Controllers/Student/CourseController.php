<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\ModuleProgress;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    /**
     * List semua course yang tersedia.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        // NOTE:
        // Kalau di tabel courses BELUM ada kolom "status", hapus where('status', 'active') ini ya.
        $courses = Course::with('mentor')
            // ->where('status', 'active')
            ->orderBy('title')
            ->paginate(9);

        // id course yang sudah di-enroll oleh user ini
        $enrolledIds = $user->coursesEnrolled()
            ->pluck('courses.id')
            ->toArray();

        return view('student.courses.index', [
            'courses'      => $courses,
            'enrolledIds'  => $enrolledIds,
        ]);
    }

    /**
     * Halaman detail satu course.
     */
    public function show(Course $course, Request $request)
    {
        $user = $request->user();

        // cek apakah user sudah enroll course ini
        $enrollment = $user->coursesEnrolled()
            ->where('courses.id', $course->id)
            ->first();

        $isEnrolled   = $enrollment !== null;
        $pivotStatus  = $enrollment?->pivot?->status ?? null;

        $course->load('mentor');

        // --- tambahan: data modul + progress untuk section "Modul Pembelajaran" ---
        $modules            = collect();
        $completedModuleIds = [];

        if ($isEnrolled) {
            $modules = $course->modules()
                ->where('is_published', true)
                ->orderBy('position')
                ->get();

            $completedModuleIds = ModuleProgress::where('user_id', $user->id)
                ->whereIn('course_module_id', $modules->pluck('id'))
                ->whereNotNull('completed_at')
                ->pluck('course_module_id')
                ->toArray();
        }

        return view('student.courses.show', [
            'course'             => $course,
            'isEnrolled'         => $isEnrolled,
            'pivotStatus'        => $pivotStatus,
            'modules'            => $modules,
            'completedModuleIds' => $completedModuleIds,
        ]);
    }

    /**
     * Aksi daftar / enroll course.
     */
    public function enroll(Course $course, Request $request)
    {
        $user = $request->user();

        $user->coursesEnrolled()
            ->syncWithoutDetaching([
                $course->id => [
                    'status' => 'enrolled',
                ],
            ]);

        return redirect()
            ->route('student.courses.show', $course)
            ->with('success', 'Kamu berhasil mendaftar course ini.');
    }
}
