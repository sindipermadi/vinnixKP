<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ForumCategory;
use Illuminate\Http\Request;

class ForumCategoryController extends Controller
{
    // LIST SEMUA KATEGORI + HANDLE MODAL CREATE/EDIT
    public function index(Request $request)
    {
        $categories = ForumCategory::orderBy('name')->get();

        // apakah sedang buka modal create / edit?
        $showCreate = $request->boolean('create');
        $editingCategory = null;
        $showEdit = false;

        if ($request->filled('edit')) {
            $editingCategory = ForumCategory::find($request->query('edit'));
            $showEdit = (bool) $editingCategory;
        }

        return view('admin.forum.categories.index', [
            'categories'      => $categories,
            'showCreate'      => $showCreate,
            'editingCategory' => $editingCategory,
            'showEdit'        => $showEdit,
        ]);
    }

    // RUTE /create -> redirect ke index + query ?create=1
    public function create()
    {
        return redirect()->route('admin.forum-categories.index', ['create' => 1]);
    }

    // SIMPAN KATEGORI BARU
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        ForumCategory::create($data);

        return redirect()
            ->route('admin.forum-categories.index')
            ->with('success', 'Kategori forum berhasil dibuat.');
    }

    // RUTE /{id}/edit -> redirect ke index + query ?edit=id
    public function edit(ForumCategory $forumCategory)
    {
        return redirect()->route('admin.forum-categories.index', [
            'edit' => $forumCategory->id,
        ]);
    }

    // UPDATE KATEGORI
    public function update(Request $request, ForumCategory $forumCategory)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        $forumCategory->update($data);

        return redirect()
            ->route('admin.forum-categories.index')
            ->with('success', 'Kategori forum berhasil diperbarui.');
    }

    // HAPUS KATEGORI
    public function destroy(ForumCategory $forumCategory)
    {
        $forumCategory->delete();

        return redirect()
            ->route('admin.forum-categories.index')
            ->with('success', 'Kategori forum berhasil dihapus.');
    }
}
