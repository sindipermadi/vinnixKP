<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\MentorSchedule;
use App\Models\MentoringSession;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ScheduleController extends Controller
{
    /**
     * Halaman Schedule Student
     * - Menampilkan jadwal SEMINGGU (Senin–Minggu)
     * - Menandai hari ini (biru)
     * - Menampilkan:
     *   - Sesi mentoring milik student
     *   - Slot available dari mentor
     */
public function index(Request $request)
{
    $user = $request->user();

    // Week start & selected date (default: hari ini)
    $today = Carbon::today();
    $now   = Carbon::now(); // ➕ pakai waktu sekarang untuk upcoming

    $selectedDate = $request->query('date')
        ? Carbon::parse($request->query('date'))
        : $today;

    // Anggap minggu dimulai Senin
    $weekStart = (clone $selectedDate)->startOfWeek(Carbon::MONDAY);
    $weekEnd   = (clone $weekStart)->addDays(6)->endOfDay();

    // Semua sesi mentoring milik student di minggu ini
    $sessions = MentoringSession::with('mentor')
        ->where('student_id', $user->id)
        ->whereBetween('scheduled_at', [$weekStart, $weekEnd])
        ->orderBy('scheduled_at')
        ->get();

    $sessionsByDate = $sessions->groupBy(function ($session) {
        return optional($session->scheduled_at)->toDateString();
    });

    // Slot mentor yang available di minggu ini
    $availableSlots = MentorSchedule::with('mentor')
        ->where('status', 'available')
        ->whereBetween('start_at', [$weekStart, $weekEnd])
        ->orderBy('start_at')
        ->get();

    $availableByDate = $availableSlots->groupBy(function ($slot) {
        return optional($slot->start_at)->toDateString();
    });

    // 🔥 Upcoming session: hanya yang BELUM completed/cancelled
    $upcomingSession = MentoringSession::with('mentor')
        ->where('student_id', $user->id)
        ->whereNotNull('scheduled_at')
        ->where('scheduled_at', '>=', $now)
        ->whereIn('status', ['pending', 'approved', 'ongoing']) // <- penting
        ->orderBy('scheduled_at')
        ->first();

    return view('student.schedule.index', [
        'user'            => $user,
        'weekStart'       => $weekStart,
        'weekEnd'         => $weekEnd,
        'today'           => $today,
        'selectedDate'    => $selectedDate,
        'sessionsByDate'  => $sessionsByDate,
        'availableByDate' => $availableByDate,
        'upcomingSession' => $upcomingSession,
    ]);
}


    /**
     * Form booking (tetap dipakai kalau klik slot “Available”).
     */
    public function showBookForm(MentorSchedule $schedule)
    {
        $user = auth()->user();

        if ($user->role !== 'student') {
            abort(403);
        }

        if ($schedule->status !== 'available') {
            return redirect()
                ->route('student.schedule.index')
                ->with('error', 'Slot tidak tersedia lagi.');
        }

        return view('student.schedule.book', compact('schedule'));
    }

    /**
     * Proses booking (tetap seperti semula).
     */
    public function book(Request $request, MentorSchedule $schedule)
    {
        $user = $request->user();

        if ($user->role !== 'student') {
            abort(403);
        }

        if ($schedule->status !== 'available') {
            return redirect()
                ->route('student.schedule.index')
                ->with('error', 'Slot tidak tersedia lagi.');
        }

        $request->validate([
            'goal'  => ['required', 'string', 'max:255'],
            'topic' => ['required', 'string', 'max:255'],
        ]);

        // buat sesi mentoring
        $session = MentoringSession::create([
            'student_id'   => $user->id,
            'mentor_id'    => $schedule->mentor_id,
            'goal'         => $request->goal,
            'topic'        => $request->topic,
            'scheduled_at' => $schedule->start_at,
            'status'       => 'pending', // nanti bisa diubah mentor/admin
            'notes'        => null,
        ]);

        // update schedule
        $schedule->update([
            'status'               => 'booked',
            'mentoring_session_id' => $session->id,
        ]);

        return redirect()
            ->route('student.mentoring.index')
            ->with('success', 'Mentoring berhasil dibooking.');
    }
}
