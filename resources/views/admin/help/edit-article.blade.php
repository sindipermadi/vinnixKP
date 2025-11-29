{{-- resources/views/admin/help/edit-article.blade.php --}}
<h1 class="text-lg md:text-xl font-semibold text-gray-900 mb-4">
    Edit Artikel Help
</h1>

@if ($errors->any())
    <div class="mb-3 rounded-xl bg-red-50 border border-red-200 px-3 py-2 text-xs text-red-700">
        <ul class="list-disc list-inside space-y-0.5">
            @foreach ($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('admin.help.update', $article->id) }}" method="POST" class="space-y-4">
    @csrf
    @method('PUT')

    {{-- Judul --}}
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">
            Judul Artikel
        </label>
        <input
            type="text"
            name="title"
            value="{{ old('title', $article->title) }}"
            class="w-full rounded-full border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm px-4 py-2"
            required
        >
    </div>

    {{-- Isi --}}
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">
            Isi Artikel
        </label>
        <textarea
            name="content"
            rows="6"
            class="w-full rounded-2xl border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm px-4 py-2"
            required
        >{{ old('content', $article->content) }}</textarea>
    </div>

    {{-- Tags --}}
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">
            Tags (pisahkan dengan koma)
        </label>
        <input
            type="text"
            name="tags"
            value="{{ old('tags', $article->tags) }}"
            class="w-full rounded-full border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm px-4 py-2"
            placeholder="contoh: akun, login, reset password"
        >
    </div>

    <div class="flex justify-end gap-3 pt-2">
        <a href="{{ route('admin.help.index') }}"
           class="px-4 py-2 rounded-full border border-gray-200 bg-gray-50 text-sm text-gray-700 hover:bg-gray-100">
            Batal
        </a>
        <button
            type="submit"
            class="px-5 py-2 rounded-full bg-blue-500 text-white text-sm font-semibold hover:bg-blue-600"
        >
            Update
        </button>
    </div>
</form>
