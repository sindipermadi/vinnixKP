<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseModule;
use Illuminate\Http\Request;

class CourseModuleController extends Controller
{
    // List module per course
    public function index(Course $course)
    {
        $course->load('modules');

        return view('admin.courses.modules.index', [
            'course'  => $course,
            'modules' => $course->modules,
        ]);
    }

    // Simpan module baru
    public function store(Request $request, Course $course)
    {
        $data = $request->validate([
            'title'        => ['required', 'string', 'max:255'],
            'content_type' => ['required', 'in:text,video'],
            'video_url'    => ['nullable', 'string', 'max:255'],
            'content'      => ['nullable', 'string'],
        ]);

        $maxPosition = $course->modules()->max('position') ?? 0;
        $data['position']   = $maxPosition + 1;
        $data['course_id']  = $course->id;
        $data['is_published'] = true;

        CourseModule::create($data);

        return redirect()
            ->route('admin.courses.modules.index', $course)
            ->with('status', 'Module berhasil dibuat.');
    }

    // Update module
    public function update(Request $request, Course $course, CourseModule $module)
    {
        abort_unless($module->course_id === $course->id, 404);

        $data = $request->validate([
            'title'        => ['required', 'string', 'max:255'],
            'content_type' => ['required', 'in:text,video'],
            'video_url'    => ['nullable', 'string', 'max:255'],
            'content'      => ['nullable', 'string'],
        ]);

        $module->update($data);

        return redirect()
            ->route('admin.courses.modules.index', $course)
            ->with('status', 'Module berhasil diperbarui.');
    }

    // Hapus module
    public function destroy(Course $course, CourseModule $module)
    {
        abort_unless($module->course_id === $course->id, 404);

        $module->delete();

        return redirect()
            ->route('admin.courses.modules.index', $course)
            ->with('status', 'Module berhasil dihapus.');
    }
}
