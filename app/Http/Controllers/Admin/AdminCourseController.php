<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\User;
use Illuminate\Http\Request;

class AdminCourseController extends Controller
{
    /**
     * List semua course.
     */
    public function index()
    {
        $courses = Course::with('mentor')->paginate(10);
        $mentors = User::where('role', 'mentor')->get();

        // halaman index biasa, tanpa modal
        return view('admin.courses.index', compact('courses', 'mentors'));
    }

    /**
     * Form tambah course.
     */
    public function create()
    {
        // tetap ambil list courses supaya background‑nya index
        $courses = Course::with('mentor')->paginate(10);
        $mentors = User::where('role', 'mentor')->get();
        $showCreateModal = true;

        return view('admin.courses.index', compact(
            'courses',
            'mentors',
            'showCreateModal'
        ));
    }

    /**
     * Simpan course baru.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'title'       => ['required', 'string', 'max:255'],
            'mentor_id'   => ['required', 'exists:users,id'],
            'description' => ['required', 'string'],
        ]);

        Course::create($data);

        return redirect()
            ->route('admin.courses.index')
            ->with('status', 'Course berhasil dibuat.');
    }

    /**
     * Form edit course.
     */
    public function edit(Course $course)
    {
        $courses = Course::with('mentor')->paginate(10);
        $mentors = User::where('role', 'mentor')->get();
        $showEditModal = true;

        return view('admin.courses.index', compact(
            'courses',
            'mentors',
            'course',
            'showEditModal'
        ));
    }

    /**
     * Update course.
     */
    public function update(Request $request, Course $course)
    {
        $data = $request->validate([
            'title'       => ['required', 'string', 'max:255'],
            'mentor_id'   => ['required', 'exists:users,id'],
            'description' => ['required', 'string'],
        ]);

        $course->update($data);

        return redirect()
            ->route('admin.courses.index')
            ->with('status', 'Course berhasil diupdate.');
    }

    /**
     * Hapus course.
     */
    public function destroy(Course $course)
    {
        $course->delete();

        return redirect()
            ->route('admin.courses.index')
            ->with('status', 'Course berhasil dihapus.');
    }
}