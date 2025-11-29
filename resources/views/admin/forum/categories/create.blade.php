{{-- resources/views/admin/forum/categories/create.blade.php --}}

<h2 class="text-lg font-semibold text-gray-900 mb-4">
    Tambah Kategori Forum
</h2>

@if ($errors->any() && old('mode') === 'create')
    <div class="mb-3 rounded-lg bg-red-50 border border-red-200 px-3 py-2 text-xs text-red-700">
        <ul class="list-disc list-inside space-y-0.5">
            @foreach ($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('admin.forum-categories.store') }}" class="space-y-4">
    @csrf
    <input type="hidden" name="mode" value="create">

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">
            Nama Kategori
        </label>
        <input
            type="text"
            name="name"
            value="{{ old('name') }}"
            class="block w-full rounded-full border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm px-4 py-2.5"
            required
        >
    </div>

    <div class="flex justify-end gap-2 pt-2">
        <a href="{{ route('admin.forum-categories.index') }}"
           class="px-4 py-2 rounded-full border border-gray-200 bg-gray-50 text-sm text-gray-700 hover:bg-gray-100">
            Batal
        </a>
        <button
            type="submit"
            class="px-5 py-2 rounded-full bg-blue-500 text-white text-sm font-semibold hover:bg-blue-600"
        >
            Simpan
        </button>
    </div>
</form>
