<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Job;
use App\Models\JobApplication;
use App\Models\ForumThread;
use App\Models\HelpArticle;
use App\Models\Course;
use App\Models\MentoringSession; // <-- untuk statistik mentoring
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // =========================
        // USER STATS
        // =========================
        $totalUsers    = User::count();
        $totalStudents = User::where('role', User::ROLE_STUDENT)->count();
        $totalMentors  = User::where('role', User::ROLE_MENTOR)->count();
        $totalAdmins   = User::where('role', User::ROLE_ADMIN)->count();

        // =========================
        // JOBS & APPLICATIONS
        // =========================
        $totalJobs   = Job::count();
        $activeJobs  = Job::where('status', 'active')->count();
        $closedJobs  = Job::where('status', 'closed')->count();

        $pendingApps  = JobApplication::where('status', 'pending')->count();
        $reviewedApps = JobApplication::where('status', 'reviewed')->count();
        $acceptedApps = JobApplication::where('status', 'accepted')->count();
        $rejectedApps = JobApplication::where('status', 'rejected')->count();

        // =========================
        // COURSES
        // =========================
        $totalCourses   = Course::count();
        $activeCourses  = Course::where('status', 'active')->count();
        $inactiveCourses = Course::where('status', '!=', 'active')->count();

        // =========================
        // MENTORING (BARU)
        // =========================
        $totalMentoringSessions = MentoringSession::count();
        $todayMentoringSessions = MentoringSession::whereDate('schedule_time', now()->toDateString())->count();
        $upcomingMentoringSessions = MentoringSession::where('schedule_time', '>', now())->count();

        // =========================
        // FORUM & HELP
        // =========================
        $totalThreads = class_exists(ForumThread::class)
            ? ForumThread::count()
            : 0;

        $helpArticles = class_exists(HelpArticle::class)
            ? HelpArticle::count()
            : 0;

        // =========================
        // LATEST DATA
        // =========================
        $latestJobs = Job::orderByDesc('created_at')
            ->take(5)
            ->get();

        $latestApplications = JobApplication::with(['student', 'job'])
            ->orderByDesc('created_at')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalStudents',
            'totalMentors',
            'totalAdmins',

            'totalJobs',
            'activeJobs',
            'closedJobs',

            'pendingApps',
            'reviewedApps',
            'acceptedApps',
            'rejectedApps',

            'totalCourses',
            'activeCourses',
            'inactiveCourses',

            'totalMentoringSessions',
            'todayMentoringSessions',
            'upcomingMentoringSessions',

            'totalThreads',
            'helpArticles',
            'latestJobs',
            'latestApplications'
        ));
    }
}
