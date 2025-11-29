<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseModule;
use App\Models\ModuleProgress;
use Illuminate\Http\Request;

class CourseLearningController extends Controller
{
    // list module di satu course (halaman belajar utama)
    public function index(Course $course)
    {
        $user = auth()->user();

        // pastikan user sudah terdaftar di course ini
        abort_unless(
            $course->students()->where('user_id', $user->id)->exists(),
            403
        );

        $modules = $course->modules()
            ->where('is_published', true)
            ->orderBy('position')
            ->get();

        $progress = ModuleProgress::where('user_id', $user->id)
            ->whereIn('course_module_id', $modules->pluck('id'))
            ->get()
            ->keyBy('course_module_id');

        return view('student.courses.learn.index', [
            'course'   => $course,
            'modules'  => $modules,
            'progress' => $progress,
        ]);
    }

    // detail module
    public function showModule(Course $course, CourseModule $module)
    {
        $user = auth()->user();

        // pastikan user enrolled
        abort_unless(
            $course->students()->where('user_id', $user->id)->exists(),
            403
        );

        // module harus milik course ini
        abort_unless($module->course_id === $course->id, 404);

        $modules = $course->modules()
            ->where('is_published', true)
            ->orderBy('position')
            ->get();

        // -----------------------------
        // GATING: semua module sebelumnya harus selesai
        // -----------------------------
        $previousModuleIds = $modules
            ->where('position', '<', $module->position)
            ->pluck('id');

        if ($previousModuleIds->count() > 0) {
            $completedPrev = ModuleProgress::where('user_id', $user->id)
                ->whereIn('course_module_id', $previousModuleIds)
                ->whereNotNull('completed_at')
                ->count();

            // kalau jumlah yg selesai < jumlah modul sebelumnya => blokir
            if ($completedPrev < $previousModuleIds->count()) {
                return redirect()
                    ->route('student.courses.learn.index', $course)
                    ->with('error', 'Selesaikan modul sebelumnya dulu ya 😊');
            }
        }

        // progress untuk module ini (auto create kalau belum ada)
        $currentProgress = ModuleProgress::firstOrCreate(
            [
                'user_id'         => $user->id,
                'course_module_id'=> $module->id,
            ],
            [] // atribut default
        );

        return view('student.courses.learn.show', [
            'course'          => $course,
            'module'          => $module,
            'modules'         => $modules,
            'currentProgress' => $currentProgress,
        ]);
    }

    // tandai module selesai
    public function completeModule(Request $request, Course $course, CourseModule $module)
    {
        $user = auth()->user();

        // pastikan user enrolled
        abort_unless(
            $course->students()->where('user_id', $user->id)->exists(),
            403
        );

        abort_unless($module->course_id === $course->id, 404);

        $progress = ModuleProgress::firstOrCreate(
            [
                'user_id'         => $user->id,
                'course_module_id'=> $module->id,
            ]
        );

        if (! $progress->completed_at) {
            $progress->completed_at = now();
            $progress->save();
        }

        // cari module berikutnya
        $nextModule = CourseModule::where('course_id', $course->id)
            ->where('position', '>', $module->position)
            ->orderBy('position')
            ->first();

        if ($nextModule) {
            return redirect()
                ->route('student.courses.learn.show', [$course, $nextModule])
                ->with('status', 'Module ditandai selesai. Lanjut ke module berikutnya! 🎉');
        }

        return redirect()
            ->route('student.courses.learn.index', $course)
            ->with('status', 'Selamat! Kamu sudah menyelesaikan semua module 🥳');
    }
}
