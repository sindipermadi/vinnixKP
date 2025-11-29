<?php

namespace App\Http\Controllers\Mentor;

use App\Http\Controllers\Controller;
use App\Models\MentoringSession;
use App\Models\MentorSchedule;
use App\Models\HelpArticle;
use App\Models\Course;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // mentor yang sedang login
        $user = $request->user();

        // Total sesi mentoring yang ditangani mentor ini
        $totalMentoring = MentoringSession::where('mentor_id', $user->id)->count();

        // Jadwal mentoring terdekat (sudah dibooking student)
        $upcomingSession = MentoringSession::where('mentor_id', $user->id)
            ->where('schedule_time', '>', now())
            ->orderBy('schedule_time')
            ->first();

        // Semua sesi mentoring hari ini
        $todaySessions = MentoringSession::where('mentor_id', $user->id)
            ->whereDate('schedule_time', now()->toDateString())
            ->orderBy('schedule_time')
            ->get();

        // Slot jadwal mentor yang akan datang (dari tabel schedules)
        $upcomingSchedules = MentorSchedule::where('mentor_id', $user->id)
            ->where('start_time', '>', now())
            ->orderBy('start_time')
            ->limit(5)
            ->get();

        // Riwayat mentoring terakhir (beberapa sesi)
        $recentSessions = MentoringSession::where('mentor_id', $user->id)
            ->where('schedule_time', '<=', now())
            ->orderByDesc('schedule_time')
            ->limit(5)
            ->get();

        // Artikel help terbaru (untuk panduan mentor)
        $helpArticles = class_exists(HelpArticle::class)
            ? HelpArticle::orderByDesc('created_at')->limit(3)->get()
            : collect();

        // ✅ My Courses: 2 course terbaru yang diajar oleh mentor ini
        $myCourses = Course::withCount('students')
            ->where('mentor_id', $user->id)
            ->latest()
            ->take(2)
            ->get();

        // ✅ Statistik tambahan: total course & total student dari semua course-nya
        $totalCourses = Course::where('mentor_id', $user->id)->count();

        $totalCourseStudents = Course::where('mentor_id', $user->id)
            ->withCount('students')
            ->get()
            ->sum('students_count');

        return view('mentor.dashboard', compact(
            'totalMentoring',
            'upcomingSession',
            'todaySessions',
            'upcomingSchedules',
            'recentSessions',
            'helpArticles',
            'myCourses',
            'totalCourses',
            'totalCourseStudents'
        ));
    }
}
