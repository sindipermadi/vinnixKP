<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\ForumCategory;
use App\Models\ForumThread;
use App\Models\ForumReply;
use App\Models\User;
use Illuminate\Http\Request;

class ForumController extends Controller
{
    // daftar semua thread milik forum
    public function index(Request $request)
    {
        $categories = ForumCategory::orderBy('name')->get();

        $threadsQuery = ForumThread::with('user', 'category')
            ->when($request->category, function ($q) use ($request) {
                $q->where('category_id', $request->category);
            })
            ->when($request->status, function ($q) use ($request) {
                $q->where('status', $request->status);
            })
            ->when($request->search, function ($q) use ($request) {
                $q->where('title', 'LIKE', "%{$request->search}%");
            });

        $threads = $threadsQuery
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        // ============= MEMBERS UNTUK TAB "Members" ============
        $threadIds = $threads->pluck('id');

        $memberIds = ForumReply::whereIn('thread_id', $threadIds)->pluck('user_id')
            ->merge($threads->pluck('user_id'))
            ->unique()
            ->filter();

        $members = User::whereIn('id', $memberIds)->get();

        return view('student.forum.index', compact(
            'threads',
            'categories',
            'members'
        ));
    }

    // form buat thread baru (halaman terpisah, kalau masih dipakai)
    public function create()
    {
        $categories = ForumCategory::orderBy('name')->get();
        return view('student.forum.create', compact('categories'));
    }

    // simpan thread baru
    public function store(Request $request)
    {
        $data = $request->validate([
            'category_id' => 'required|exists:forum_categories,id',
            'title'       => 'required|string|max:255',
            'body'        => 'required|string',
        ]);

        $data['user_id'] = auth()->id();

        ForumThread::create($data);

        return redirect()
            ->route('student.forum.index')
            ->with('success', 'Thread berhasil dibuat.');
    }

    // detail thread + balasan
    public function show(ForumThread $thread)
    {
        $replies = $thread->replies()
            ->with('user')
            ->orderBy('created_at')
            ->get();

        $solution   = $replies->where('is_solution', true)->count();
        $categories = ForumCategory::orderBy('name')->get(); // <-- TAMBAH INI

        return view('student.forum.show', compact(
            'thread',
            'replies',
            'solution',
            'categories' // <-- DIKIRIM KE VIEW
        ));
    }

    // UPDATE thread (dipakai oleh form edit di show.blade.php)
    public function update(Request $request, ForumThread $thread)
    {
        // Biar cuma pemilik thread yang boleh edit
        if ($thread->user_id !== auth()->id()) {
            abort(403);
        }

        $data = $request->validate([
            'category_id' => 'required|exists:forum_categories,id',
            'title'       => 'required|string|max:255',
            'body'        => 'required|string',
        ]);

        $thread->update($data);

        return redirect()
            ->route('student.forum.show', $thread->id)
            ->with('success', 'Thread berhasil diupdate.');
    }

    // kirim balasan
    public function reply(Request $request, ForumThread $thread)
    {
        $data = $request->validate([
            'body' => 'required|string',
        ]);

        ForumReply::create([
            'thread_id' => $thread->id,
            'user_id'   => auth()->id(),
            'body'      => $data['body'],
        ]);

        return back()->with('success', 'Balasan berhasil dikirim.');
    }

    public function markSolution(ForumThread $thread, ForumReply $reply)
    {
        if ($reply->thread_id !== $thread->id) {
            abort(404);
        }

        ForumReply::where('thread_id', $thread->id)
            ->update(['is_solution' => false]);

        $reply->update(['is_solution' => true]);

        $thread->update(['status' => 'solved']);

        return back()->with('success', 'Balasan ditandai sebagai solusi.');
    }
}
