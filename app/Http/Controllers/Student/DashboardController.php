<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\MentoringSession;
use App\Models\JobApplication;
use App\Models\HelpArticle;
use App\Models\Course;

class DashboardController extends Controller
{
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $now  = now();

        // ================== MENTORING & JOB (lama) ==================
        // Total sesi mentoring
        $totalMentoring = MentoringSession::where('student_id', $user->id)->count();

        // Jadwal mentoring terdekat
        $nextSchedule = MentoringSession::where('student_id', $user->id)
            ->where('schedule_time', '>', $now)
            ->with('mentor')
            ->orderBy('schedule_time', 'asc')
            ->first();

        // Riwayat mentoring terbaru
        $recentMentoring = MentoringSession::where('student_id', $user->id)
            ->where('schedule_time', '<=', $now)
            ->orderBy('schedule_time', 'desc')
            ->first();

        // Lamaran pekerjaan terbaru
        $latestApplication = JobApplication::with('job')
            ->where('student_id', $user->id)
            ->latest()
            ->first();

        // Artikel bantuan terbaru
        $latestHelpArticle = HelpArticle::latest()->first();

        // ================== COURSES (baru) ==================
        // 2 course terakhir yang di‑enroll student
        $enrolledCourses = $user->coursesEnrolled()
            ->with('mentor')                    // butuh relasi mentor di Course
            ->orderBy('courses.created_at', 'desc')
            ->take(2)
            ->get();

        // Kumpulan instructor (mentor) dari semua course yg diikuti student
        $courseInstructors = $user->coursesEnrolled()
            ->with('mentor')
            ->get()
            ->pluck('mentor')   // ambil object mentor‑nya
            ->filter()          // buang yg null
            ->unique('id')      // unik per mentor
            ->values();         // reset index

        // Kirim ke Blade
        return view('student.dashboard', compact(
            'user',
            'totalMentoring',
            'nextSchedule',
            'recentMentoring',
            'latestApplication',
            'latestHelpArticle',
            'enrolledCourses',
            'courseInstructors'
        ));
    }
}
