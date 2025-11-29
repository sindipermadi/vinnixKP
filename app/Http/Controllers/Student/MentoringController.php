<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\MentoringSession;
use App\Models\User;
use Illuminate\Http\Request;

class MentoringController extends Controller
{
    // list sesi mentoring milik mahasiswa
    public function index(Request $request)
    {
        $user = $request->user();

        // Semua sesi mentoring milik student ini
        $sessions = MentoringSession::with('mentor')
            ->where('student_id', $user->id)
            ->orderByDesc('scheduled_at')
            ->get();

        // Mentor yang tersedia
        $mentors = User::where('role', User::ROLE_MENTOR)->get();

        // Sesi terdekat (kalau ada)
        $upcomingSession = $sessions
            ->filter(fn($s) => $s->scheduled_at && $s->scheduled_at >= now())
            ->sortBy('scheduled_at')
            ->first();

        return view('student.mentoring.index', compact(
            'user',
            'sessions',
            'mentors',
            'upcomingSession'
        ));
    }

    public function create()
    {
        $mentors = User::where('role', User::ROLE_MENTOR)->get();

        return view('student.mentoring.create', compact('mentors'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'mentor_id'    => ['required', 'exists:users,id'],
            'goal'         => ['required', 'string', 'max:255'],
            'topic'        => ['required', 'string', 'max:255'],
            'scheduled_at' => ['nullable', 'date'],
        ]);

        MentoringSession::create([
            'student_id'   => auth()->id(),
            'mentor_id'    => $request->mentor_id,
            'goal'         => $request->goal,
            'topic'        => $request->topic,
            'scheduled_at' => $request->scheduled_at,
            'status'       => 'pending',
        ]);

        return redirect()
            ->route('student.mentoring.index')
            ->with('success', 'Mentoring request created.');
    }

    /**
     * ✅ Tandai sesi mentoring sudah selesai
     */
    public function markDone(Request $request, MentoringSession $session)
    {
        $user = $request->user();

        // Pastikan ini sesi milik student yang login
        if ($session->student_id !== $user->id) {
            abort(403);
        }

        // Biar yang bisa ditandai selesai hanya status tertentu
        if (! in_array($session->status, ['approved', 'ongoing', 'scheduled'])) {
            return back()->with('error', 'Sesi ini tidak bisa ditandai selesai.');
        }

        $session->update([
            'status' => 'completed',
        ]);

        return back()->with('success', 'Sesi mentoring ditandai sudah selesai.');
    }

    /**
     * ✅ Detail 1 sesi mentoring
     */
    public function show(MentoringSession $session)
    {
        $user = auth()->user();

        // Pastikan sesi ini memang milik student yang login
        if ($session->student_id !== $user->id) {
            abort(403);
        }

        return view('student.mentoring.show', [
            'user'    => $user,
            'session' => $session->load('mentor'),
        ]);
    }
}
