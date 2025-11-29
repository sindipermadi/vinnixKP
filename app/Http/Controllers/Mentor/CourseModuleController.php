<?php

namespace App\Http\Controllers\Mentor;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseModule;
use Illuminate\Http\Request;

class CourseModuleController extends Controller
{
    /**
     * Pastikan course ini memang diajar oleh mentor login.
     */
    protected function authorizeCourse(Course $course)
    {
        abort_unless(
            $course->mentor_id === auth()->id(),
            403,
            'Kamu tidak berhak mengelola modul course ini.'
        );
    }

    public function index(Request $request, Course $course)
    {
        $this->authorizeCourse($course);

        $modules = $course->modules()->orderBy('position')->get();

        // kalau ada ?edit=ID di query, kita load modul tsb untuk form edit
        $editingModule = null;
        if ($request->filled('edit')) {
            $editingModule = $course->modules()
                ->where('id', $request->query('edit'))
                ->first();
        }

        return view('mentor.courses.modules.index', [
            'course'        => $course,
            'modules'       => $modules,
            'editingModule' => $editingModule,
        ]);
    }

    public function store(Request $request, Course $course)
    {
        $this->authorizeCourse($course);

        $data = $request->validate([
            'title'        => ['required', 'string', 'max:255'],
            'content_type' => ['required', 'in:text,video'],
            'video_url'    => ['nullable', 'string', 'max:500'],
            'content'      => ['nullable', 'string'],
        ]);

        // auto position: paling belakang + 1
        $maxPosition = $course->modules()->max('position') ?? 0;

        CourseModule::create([
            'course_id'    => $course->id,
            'title'        => $data['title'],
            'content_type' => $data['content_type'],
            'video_url'    => $data['content_type'] === 'video' ? $data['video_url'] : null,
            'content'      => $data['content'],
            'position'     => $maxPosition + 1,
            'is_published' => true,
        ]);

        return redirect()
            ->route('mentor.courses.modules.index', $course)
            ->with('status', 'Modul baru berhasil dibuat.');
    }

    public function update(Request $request, Course $course, CourseModule $module)
    {
        $this->authorizeCourse($course);

        // pastikan modul memang milik course ini
        abort_unless($module->course_id === $course->id, 404);

        $data = $request->validate([
            'title'        => ['required', 'string', 'max:255'],
            'content_type' => ['required', 'in:text,video'],
            'video_url'    => ['nullable', 'string', 'max:500'],
            'content'      => ['nullable', 'string'],
            'position'     => ['nullable', 'integer', 'min:1'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        $module->title        = $data['title'];
        $module->content_type = $data['content_type'];
        $module->video_url    = $data['content_type'] === 'video' ? $data['video_url'] : null;
        $module->content      = $data['content'];

        if (isset($data['position'])) {
            $module->position = $data['position'];
        }

        $module->is_published = $request->boolean('is_published', true);
        $module->save();

        return redirect()
            ->route('mentor.courses.modules.index', $course)
            ->with('status', 'Modul berhasil diupdate.');
    }

    public function destroy(Course $course, CourseModule $module)
    {
        $this->authorizeCourse($course);
        abort_unless($module->course_id === $course->id, 404);

        // optional: nanti bisa cek kalau sudah ada progress student
        $module->delete();

        return redirect()
            ->route('mentor.courses.modules.index', $course)
            ->with('status', 'Modul berhasil dihapus.');
    }
}
