<?php

use Illuminate\Support\Facades\Route;

// CONTROLLERS
use App\Http\Controllers\ProfileController;

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\MentoringController as AdminMentoringController;
use App\Http\Controllers\Admin\JobController as AdminJobController;
use App\Http\Controllers\Admin\ForumCategoryController as AdminForumCategoryController;
use App\Http\Controllers\Admin\HelpController;
use App\Http\Controllers\Admin\AdminCourseController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\CourseModuleController;

use App\Http\Controllers\Auth\GoogleController;

use App\Http\Controllers\HelpViewerController;

use App\Http\Controllers\Student\DashboardController as StudentDashboardController;
use App\Http\Controllers\Student\MentoringController as StudentMentoringController;
use App\Http\Controllers\Student\ScheduleController as StudentScheduleController;
use App\Http\Controllers\Student\JobController as StudentJobController;
use App\Http\Controllers\Student\ForumController as StudentForumController;
use App\Http\Controllers\Student\CourseController as StudentCourseController;
use App\Http\Controllers\Student\CourseLearningController;

use App\Http\Controllers\Mentor\DashboardController as MentorDashboardController;
use App\Http\Controllers\Mentor\MentoringController as MentorMentoringController;
use App\Http\Controllers\Mentor\ScheduleController as MentorScheduleController;
use App\Http\Controllers\Mentor\MentorCourseController;
use App\Http\Controllers\Mentor\CourseModuleController as MentorCourseModuleController;


// =========================
// ROOT PAGE
// =========================
Route::get('/', function () {
    return redirect()->route('login');
});

// =========================
// GOOGLE OAUTH ROUTES
// =========================
Route::get('/auth/google', [GoogleController::class, 'redirect'])
    ->name('auth.google.redirect');

Route::get('/auth/google/callback', [GoogleController::class, 'callback'])
    ->name('auth.google.callback');

// Auth Breeze (login, register, dll)
require __DIR__ . '/auth.php';

// =========================
// PROFILE (SEMUA ROLE)
// =========================
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // tambahan: ganti password
    Route::patch('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
});

// =========================
// REDIRECT SETELAH LOGIN
// =========================
Route::get('/dashboard', function () {
    $user = auth()->user();

    if (! $user) {
        return redirect()->route('login');
    }

    return match ($user->role) {
        'admin'   => redirect()->route('admin.dashboard'),
        'mentor'  => redirect()->route('mentor.dashboard'),
        'student' => redirect()->route('student.dashboard'),
        default   => abort(403),
    };
})->middleware(['auth', 'verified'])->name('dashboard');


// ======================================================================
// ADMIN ROUTES
// ======================================================================
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        // Mentoring Admin
        Route::get('/mentoring', [AdminMentoringController::class, 'index'])->name('mentoring.index');
        Route::get('/mentoring/print', [AdminMentoringController::class, 'print'])->name('mentoring.print');
        Route::get('/mentoring/pdf', [AdminMentoringController::class, 'pdf'])->name('mentoring.pdf');

        // ==================== COURSES (ADMIN) ====================
        Route::prefix('courses')->name('courses.')->group(function () {

            // List semua course
            Route::get('/', [AdminCourseController::class, 'index'])->name('index');

            // Form tambah course
            Route::get('/create', [AdminCourseController::class, 'create'])->name('create');

            // Simpan course baru
            Route::post('/', [AdminCourseController::class, 'store'])->name('store');

            // Form edit course
            Route::get('/{course}/edit', [AdminCourseController::class, 'edit'])->name('edit');

            // Update course
            Route::put('/{course}', [AdminCourseController::class, 'update'])->name('update');

            // Hapus course
            Route::delete('/{course}', [AdminCourseController::class, 'destroy'])->name('destroy');
        });
        // ================== END COURSES (ADMIN) ==================

        // ================== MODULES PER COURSE (ADMIN) ==================
        Route::prefix('courses/{course}')->name('courses.')->group(function () {
            Route::get('modules', [CourseModuleController::class, 'index'])->name('modules.index');
            Route::post('modules', [CourseModuleController::class, 'store'])->name('modules.store');
            Route::put('modules/{module}', [CourseModuleController::class, 'update'])->name('modules.update');
            Route::delete('modules/{module}', [CourseModuleController::class, 'destroy'])->name('modules.destroy');
        });
        // ================== END MODULES (ADMIN) ==================

        // CRUD Jobs
        Route::get('/jobs', [AdminJobController::class, 'index'])->name('jobs.index');
        Route::get('/jobs/create', [AdminJobController::class, 'create'])->name('jobs.create');
        Route::post('/jobs', [AdminJobController::class, 'store'])->name('jobs.store');
        Route::get('/jobs/{job}/edit', [AdminJobController::class, 'edit'])->name('jobs.edit');
        Route::put('/jobs/{job}', [AdminJobController::class, 'update'])->name('jobs.update');
        Route::delete('/jobs/{job}', [AdminJobController::class, 'destroy'])->name('jobs.destroy');

        // Pelamar
        Route::get('/jobs/{job}/applications', [AdminJobController::class, 'applications'])->name('jobs.applications');
        Route::put('/jobs/{job}/applications/{application}', [AdminJobController::class, 'updateApplication'])->name('jobs.applications.update');

        // FORUM CATEGORIES (ADMIN)
        Route::get('/forum-categories', [AdminForumCategoryController::class, 'index'])->name('forum-categories.index');
        Route::get('/forum-categories/create', [AdminForumCategoryController::class, 'create'])->name('forum-categories.create');
        Route::post('/forum-categories', [AdminForumCategoryController::class, 'store'])->name('forum-categories.store');
        Route::get('/forum-categories/{forumCategory}/edit', [AdminForumCategoryController::class, 'edit'])->name('forum-categories.edit');
        Route::put('/forum-categories/{forumCategory}', [AdminForumCategoryController::class, 'update'])->name('forum-categories.update');
        Route::delete('/forum-categories/{forumCategory}', [AdminForumCategoryController::class, 'destroy'])->name('forum-categories.destroy');

        // HELP MANAGEMENT (ADMIN)
        Route::prefix('help')->name('help.')->group(function () {
            Route::get('/', [HelpController::class, 'index'])->name('index');

            Route::get('/create', [HelpController::class, 'createArticle'])->name('create');
            Route::post('/store', [HelpController::class, 'storeArticle'])->name('store');

            Route::get('/{article}/show', [HelpController::class, 'show'])->name('show');

            Route::get('/article/{article}/edit', [HelpController::class, 'editArticle'])->name('edit');
            Route::put('/article/{article}', [HelpController::class, 'updateArticle'])->name('update');
            Route::delete('/article/{article}', [HelpController::class, 'deleteArticle'])->name('delete');
        });

        // Users management
        Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
        Route::get('/users/{user}/edit', [AdminUserController::class, 'edit'])->name('users.edit');
        Route::put('/users/{user}', [AdminUserController::class, 'update'])->name('users.update');
        Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');
        Route::patch(
            '/users/{user}/toggle-status',
            [AdminUserController::class, 'toggleStatus']
        )->name('users.toggle-status');
    });


// ======================================================================
// STUDENT ROUTES
// ======================================================================
Route::middleware(['auth', 'role:student'])
    ->prefix('student')
    ->name('student.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [StudentDashboardController::class, 'index'])->name('dashboard');

        // Mentoring
        Route::get('/mentoring', [StudentMentoringController::class, 'index'])->name('mentoring.index');
        Route::get('/mentoring/create', [StudentMentoringController::class, 'create'])->name('mentoring.create');
        Route::post('/mentoring', [StudentMentoringController::class, 'store'])->name('mentoring.store');

        // detail 1 sesi mentoring
        Route::get('/mentoring/{session}', [StudentMentoringController::class, 'show'])
            ->name('mentoring.show');

        // tandai sesi mentoring sudah selesai
        Route::match(['put', 'patch'], '/mentoring/{session}/done', [StudentMentoringController::class, 'markDone'])
            ->name('mentoring.done');

        // Schedule
        Route::get('/schedule', [StudentScheduleController::class, 'index'])->name('schedule.index');
        Route::get('/schedule/{schedule}/book', [StudentScheduleController::class, 'showBookForm'])->name('schedule.book.form');
        Route::post('/schedule/{schedule}/book', [StudentScheduleController::class, 'book'])->name('schedule.book');

        // Jobs
        Route::get('/jobs', [StudentJobController::class, 'index'])->name('jobs.index');
        Route::get('/jobs/{job}', [StudentJobController::class, 'show'])->name('jobs.show');
        Route::post('/jobs/{job}/apply', [StudentJobController::class, 'apply'])->name('jobs.apply');
        Route::get('/applications', [StudentJobController::class, 'applications'])->name('jobs.applications');

        // FORUM (STUDENT)
        Route::prefix('forum')->name('forum.')->group(function () {
            Route::get('/', [StudentForumController::class, 'index'])->name('index');
            Route::get('/create', [StudentForumController::class, 'create'])->name('create');
            Route::post('/store', [StudentForumController::class, 'store'])->name('store');
            Route::get('/thread/{thread}', [StudentForumController::class, 'show'])->name('show');
            Route::post('/thread/{thread}/reply', [StudentForumController::class, 'reply'])->name('reply');
            Route::put('/thread/{thread}/reply/{reply}/mark-solution', [StudentForumController::class, 'markSolution'])->name('mark-solution');

            // 🔧 INI YANG TADI SALAH, PERBAIKANNYA DI SINI:
            // tadinya: Route::put('/forum/thread/{thread}', ...)->name('forum.update');
            Route::put('/thread/{thread}', [StudentForumController::class, 'update'])->name('update');
        });

        // HELP VIEWER (STUDENT)
        Route::prefix('help')->name('help.')->group(function () {
            Route::get('/', [HelpViewerController::class, 'index'])->name('index');
            Route::get('/category/{category}', [HelpViewerController::class, 'showCategory'])->name('category');
            Route::get('/article/{article}', [HelpViewerController::class, 'show'])->name('show');
            Route::get('/{tag}/tag', [HelpViewerController::class, 'showTag'])->name('tag');
        });

        // COURSES (STUDENT) – list & enroll
        Route::prefix('courses')->name('courses.')->group(function () {
            Route::get('/', [StudentCourseController::class, 'index'])->name('index');
            Route::get('/{course}', [StudentCourseController::class, 'show'])->name('show');
            Route::post('/{course}/enroll', [StudentCourseController::class, 'enroll'])->name('enroll');
        });

        // STUDENT – belajar course (modules)
        Route::prefix('courses/{course}')->name('courses.learn.')->group(function () {
            Route::get('learn', [CourseLearningController::class, 'index'])->name('index');
            Route::get('modules/{module}', [CourseLearningController::class, 'showModule'])->name('show');
            Route::post('modules/{module}/complete', [CourseLearningController::class, 'completeModule'])->name('complete');
        });

    });

// ======================================================================
// MENTOR ROUTES
// ======================================================================
Route::middleware(['auth', 'role:mentor'])
    ->prefix('mentor')
    ->name('mentor.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [MentorDashboardController::class, 'index'])->name('dashboard');

        // Mentoring
        Route::get('/mentoring', [MentorMentoringController::class, 'index'])->name('mentoring.index');
        Route::get('/mentoring/{session}/edit', [MentorMentoringController::class, 'edit'])->name('mentoring.edit');
        Route::put('/mentoring/{session}', [MentorMentoringController::class, 'update'])->name('mentoring.update');

        // Schedule
        Route::get('/schedule', [MentorScheduleController::class, 'index'])->name('schedule.index');
        Route::get('/schedule/create', [MentorScheduleController::class, 'create'])->name('schedule.create');
        Route::post('/schedule', [MentorScheduleController::class, 'store'])->name('schedule.store');
        Route::get('/schedule/{schedule}/edit', [MentorScheduleController::class, 'edit'])->name('schedule.edit');
        Route::put('/schedule/{schedule}', [MentorScheduleController::class, 'update'])->name('schedule.update');
        Route::delete('/schedule/{schedule}', [MentorScheduleController::class, 'destroy'])->name('schedule.destroy');

        // FORUM (MENTOR)
        Route::prefix('forum')->name('forum.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Mentor\ForumController::class, 'index'])->name('index');
            Route::get('/thread/{thread}', [\App\Http\Controllers\Mentor\ForumController::class, 'show'])->name('show');
            Route::post('/thread/{thread}/reply', [\App\Http\Controllers\Mentor\ForumController::class, 'reply'])->name('reply');
            Route::put(
                '/thread/{thread}/reply/{reply}/mark-solution',
                [\App\Http\Controllers\Mentor\ForumController::class, 'markSolution']
            )->name('mark-solution');
        });

        // HELP VIEWER (MENTOR)
        Route::prefix('help')->name('help.')->group(function () {
            Route::get('/', [HelpViewerController::class, 'index'])->name('index');
            Route::get('/category/{category}', [HelpViewerController::class, 'showCategory'])->name('category');
            Route::get('/article/{article}', [HelpViewerController::class, 'show'])->name('show');
            Route::get('/{tag}/tag', [HelpViewerController::class, 'showTag'])->name('tag');
        });

        // ================ COURSES (MENTOR) ================
        Route::prefix('courses')->name('courses.')->group(function () {

            // list semua course yang diajar mentor ini
            Route::get('/', [MentorCourseController::class, 'index'])
                ->name('index');

            // detail satu course + daftar student yang ikut
            Route::get('/{course}', [MentorCourseController::class, 'show'])
                ->name('show');
        });

        // ================ COURSE MODULES (MENTOR) ================
    Route::prefix('courses/{course}')->name('courses.modules.')->group(function () {
    Route::get('/modules', [\App\Http\Controllers\Mentor\CourseModuleController::class, 'index'])->name('index');
    Route::post('/modules', [\App\Http\Controllers\Mentor\CourseModuleController::class, 'store'])->name('store');
    Route::put('/modules/{module}', [\App\Http\Controllers\Mentor\CourseModuleController::class, 'update'])->name('update');
    Route::delete('/modules/{module}', [\App\Http\Controllers\Mentor\CourseModuleController::class, 'destroy'])->name('destroy');
});
    // ================ MENTOR – KELOLA MODUL COURSE ================
    Route::prefix('courses/{course}/modules')->name('courses.modules.')->group(function () {
        Route::get('/', [MentorCourseModuleController::class, 'index'])->name('index');
        Route::post('/', [MentorCourseModuleController::class, 'store'])->name('store');
        Route::put('/{module}', [MentorCourseModuleController::class, 'update'])->name('update');
        Route::delete('/{module}', [MentorCourseModuleController::class, 'destroy'])->name('destroy');
    });

    });
