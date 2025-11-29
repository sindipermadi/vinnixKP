<?php

namespace App\Http\Controllers;

use App\Models\HelpArticle;
use Illuminate\Http\Request;

class HelpViewerController extends Controller
{
    /**
     * Halaman index Help: list semua artikel + search.
     */
    public function index(Request $request)
    {
        $query = $request->input('q');

        $articles = HelpArticle::query()
            ->when($query, function ($q) use ($query) {
                $like = '%' . $query . '%';

                $q->where(function ($inner) use ($like, $query) {
                    $inner->where('title', 'like', $like)
                        ->orWhere('content', 'like', $like)
                        ->orWhere('tags', 'like', $like);
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('help.index', [
            'articles' => $articles,
            'search'   => $query,
        ]);
    }

    /**
     * Detail artikel help.
     */
    public function show(HelpArticle $article)
    {
        return view('help.show', compact('article'));
    }

    /**
     * Filter berdasarkan satu tag (opsional).
     */
    public function showTag(string $tag)
    {
        $articles = HelpArticle::where('tags', 'like', '%'.$tag.'%')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('help.index', [
            'articles' => $articles,
            'search'   => $tag,
        ]);
    }
}
