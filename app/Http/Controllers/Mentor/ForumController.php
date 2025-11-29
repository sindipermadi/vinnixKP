<?php

namespace App\Http\Controllers\Mentor;

use App\Http\Controllers\Controller;
use App\Models\ForumThread;
use App\Models\ForumReply;
use Illuminate\Http\Request;
use App\Models\ForumCategory;

class ForumController extends Controller
{
    // LIST SEMUA THREAD UNTUK MENTOR
public function index(Request $request)
{
    $categories = \App\Models\ForumCategory::orderBy('name')->get();

    $threads = ForumThread::with('user', 'category')
        ->when($request->category, function ($q) use ($request) {
            $q->where('category_id', $request->category);
        })
        ->when($request->status, function ($q) use ($request) {
            $q->where('status', $request->status);
        })
        ->when($request->search, function ($q) use ($request) {
            $q->where('title', 'LIKE', "%{$request->search}%");
        })
        ->orderByDesc('created_at')
        ->paginate(10)
        ->withQueryString();

    return view('mentor.forum.index', compact('threads', 'categories'));
}


    // DETAIL THREAD + SEMUA REPLIES
    public function show(ForumThread $thread)
    {
        $replies = $thread->replies()
            ->with('user')
            ->orderBy('created_at')
            ->get();

        return view('mentor.forum.show', compact('thread', 'replies'));
    }

    // MENTOR BALAS THREAD
    public function reply(Request $request, ForumThread $thread)
    {
        $data = $request->validate([
            'body' => ['required', 'string'],
        ]);

        ForumReply::create([
            'thread_id' => $thread->id,
            'user_id'   => $request->user()->id,
            'body'      => $data['body'],
        ]);

        return back()->with('success', 'Balasan berhasil dikirim.');
    }

    // TANDAI SALAH SATU REPLY SEBAGAI SOLUSI

    public function markSolution(\App\Models\ForumThread $thread, \App\Models\ForumReply $reply)
{
    $user = auth()->user();

    // Opsional: batasi siapa yang boleh tandai solusi
    // misalnya mentor atau pembuat thread saja
    // if ($user->id !== $thread->user_id && $user->role !== 'mentor') {
    //     abort(403);
    // }

    // Pastikan reply memang milik thread ini
    if ($reply->thread_id !== $thread->id) {
        abort(404);
    }

    // Reset semua solusi di thread ini
    $thread->replies()->update(['is_solution' => false]);

    // Tandai reply ini sebagai solusi
    $reply->is_solution = true;
    $reply->save();

    // Update status thread
    $thread->status = 'solved';
    $thread->save();

    return back()->with('success', 'Balasan ini ditandai sebagai solusi.');
}

}
