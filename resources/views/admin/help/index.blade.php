{{-- resources/views/admin/help/index.blade.php --}}
<x-app-layout>
    <div class="py-6 bg-[#f3f5fb] min-h-screen">
        <div
            x-data="{
                sidebarOpen: false,
                showDeleteConfirm: false,
                deleteFormId: null,
                deleteTitle: ''
            }"
            class="w-full px-4 sm:px-6 lg:px-10 relative"
        >
            {{-- ============== TOP BAR ============== --}}
            <div class="mb-8 space-y-3 md:space-y-0 md:flex md:items-center md:justify-between md:gap-6">
                {{-- KIRI: logo teks + hamburger --}}
                <div class="flex items-center gap-3">
                    {{-- Hamburger (mobile) --}}
                    <button
                        type="button"
                        class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-blue-500 text-white shadow md:hidden"
                        @click="sidebarOpen = true"
                    >
                        <span class="sr-only">Open menu</span>
                        <span class="flex flex-col gap-0.5">
                            <span class="block w-5 h-0.5 bg-white rounded"></span>
                            <span class="block w-4 h-0.5 bg-white rounded"></span>
                            <span class="block w-5 h-0.5 bg-white rounded"></span>
                        </span>
                    </button>

                    <div class="text-lg md:text-xl font-extrabold tracking-wide text-blue-500 whitespace-nowrap">
                        V WORKSHOP <span class="text-gray-500">– Admin</span>
                    </div>
                </div>

                {{-- TENGAH + KANAN: search & help --}}
                <div class="flex items-center gap-4 md:flex-1">
                    {{-- Search global admin --}}
                    <form method="GET" action="{{ route('admin.dashboard') }}" class="flex-1">
                        <div
                            class="flex items-center bg-white rounded-full px-5 py-2 shadow
                                   transition-all duration-200
                                   focus-within:ring-2 focus-within:ring-blue-300"
                        >
                            <svg class="w-4 h-4 text-gray-400 mr-3" xmlns="http://www.w3.org/2000/svg"
                                 fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M21 21l-4.35-4.35M10.5 18a7.5 7.5 0 100-15 7.5 7.5 0 000 15z" />
                            </svg>
                            <input
                                type="text"
                                name="q"
                                class="flex-1 bg-transparent border-none focus:ring-0 text-sm placeholder-gray-400"
                                placeholder="Cari data, job, atau bantuan admin..."
                            >
                        </div>
                    </form>

                    {{-- Help link --}}
                    <div class="whitespace-nowrap hidden sm:block">
                        @if (Route::has('admin.help.index'))
                            <a href="{{ route('admin.help.index') }}"
                               class="text-xs md:text-sm font-semibold text-gray-800 hover:text-blue-600">
                                Help
                            </a>
                        @else
                            <span class="text-xs md:text-sm font-semibold text-gray-400">
                                Help
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            {{-- OVERLAY sidebar (mobile) --}}
            <div
                x-show="sidebarOpen"
                x-transition.opacity
                @click="sidebarOpen = false"
                class="fixed inset-0 bg-black/40 z-30 lg:hidden"
            ></div>

            <div class="flex gap-6 lg:gap-8">
                {{-- ============== SIDEBAR ADMIN FINAL ============== --}}
                @include('admin.partials.sidebar')

                {{-- ============== MAIN CONTENT ============== --}}
                <main class="flex-1 space-y-6">
                    {{-- Header --}}
                    <div class="flex items-center justify-between mb-2">
                        <div>
                            <h1 class="text-2xl font-semibold text-gray-800">
                                Help Management
                            </h1>
                            <p class="text-sm text-gray-500">
                                Kelola artikel Help Center untuk admin, mentor, dan student.
                            </p>
                        </div>

                        {{-- Tombol tambah: pakai query ?create=1 agar muncul modal --}}
                        <a href="{{ route('admin.help.index', ['create' => 1]) }}"
                           class="inline-flex items-center px-4 py-2 rounded-full bg-blue-500 text-white text-sm font-semibold hover:bg-blue-600">
                            + Tambah Artikel
                        </a>
                    </div>

                    {{-- Alert sukses --}}
                    @if (session('success'))
                        <div class="mb-4 rounded-lg bg-green-50 border border-green-200 px-4 py-3 text-sm text-green-800">
                            {{ session('success') }}
                        </div>
                    @endif

                    {{-- Tabel artikel --}}
                    <div class="bg-white rounded-2xl shadow-md overflow-hidden">
                        <table class="min-w-full text-sm">
                            <thead class="bg-gray-50 border-b">
                                <tr>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Judul</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600 hidden md:table-cell">Tags</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600 hidden md:table-cell">Dibuat</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($articles as $article)
                                    <tr class="border-b last:border-b-0 hover:bg-gray-50">
                                        <td class="px-4 py-3">
                                            <a href="{{ route('admin.help.show', $article->id) }}"
                                               class="font-semibold text-gray-800 hover:text-blue-600">
                                                {{ $article->title }}
                                            </a>
                                        </td>
                                        <td class="px-4 py-3 text-gray-500 hidden md:table-cell">
                                            {{ $article->tags ?: '-' }}
                                        </td>
                                        <td class="px-4 py-3 text-xs text-gray-400 hidden md:table-cell">
                                            {{ $article->created_at?->format('d M Y H:i') }}
                                        </td>
                                        <td class="px-4 py-3">
                                            <div class="flex flex-wrap items-center gap-2">
                                                {{-- Edit: tetap di index, pakai modal --}}
                                                <a href="{{ route('admin.help.index', ['edit' => $article->id]) }}"
                                                   class="inline-flex px-3 py-1 rounded-full border border-blue-500 text-blue-600 text-xs font-semibold hover:bg-blue-50">
                                                    Edit
                                                </a>

                                                {{-- Delete: modern confirm --}}
                                                <form
                                                    id="delete-article-{{ $article->id }}"
                                                    action="{{ route('admin.help.delete', $article->id) }}"
                                                    method="POST"
                                                >
                                                    @csrf
                                                    @method('DELETE')
                                                    <button
                                                        type="button"
                                                        class="inline-flex px-3 py-1 rounded-full border border-red-500 text-red-600 text-xs font-semibold hover:bg-red-50"
                                                        @click="
                                                            showDeleteConfirm = true;
                                                            deleteFormId = 'delete-article-{{ $article->id }}';
                                                            deleteTitle = '{{ addslashes($article->title) }}';
                                                        "
                                                    >
                                                        Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-4 py-6 text-center text-sm text-gray-500">
                                            Belum ada artikel help yang dibuat.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </main>
            </div>

            {{-- ============== MODERN DELETE CONFIRM ============== --}}
            <div
                x-show="showDeleteConfirm"
                x-transition.opacity
                class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm"
                style="display: none;"
            >
                <div
                    x-transition
                    class="bg-white rounded-3xl shadow-2xl max-w-sm w-full mx-4 p-6"
                >
                    <h2 class="text-base font-semibold text-gray-900 mb-1">
                        Hapus Artikel?
                    </h2>
                    <p class="text-sm text-gray-600 mb-4">
                        Yakin ingin menghapus artikel
                        <span class="font-semibold" x-text="deleteTitle"></span>?
                        Tindakan ini tidak dapat dibatalkan.
                    </p>

                    <div class="flex justify-end gap-2 mt-4">
                        <button
                            type="button"
                            class="px-4 py-2 rounded-full border border-gray-300 text-sm text-gray-700 hover:bg-gray-50"
                            @click="showDeleteConfirm = false; deleteFormId = null; deleteTitle = ''"
                        >
                            Batal
                        </button>
                        <button
                            type="button"
                            class="px-4 py-2 rounded-full bg-red-500 text-white text-sm font-semibold hover:bg-red-600"
                            @click="
                                if (deleteFormId) {
                                    document.getElementById(deleteFormId).submit();
                                }
                            "
                        >
                            Hapus
                        </button>
                    </div>
                </div>
            </div>

            {{-- ============== MODAL TAMBAH ARTIKEL (FLOATING CARD) ============== --}}
            @if(request()->has('create'))
                <div class="fixed inset-0 bg-black/40 backdrop-blur-sm flex items-center justify-center z-50">
                    <div class="bg-white rounded-3xl shadow-2xl w-full max-w-2xl mx-4 p-6 relative">
                        {{-- Tombol close --}}
                        <a href="{{ route('admin.help.index') }}"
                           class="absolute top-3 right-4 text-gray-400 hover:text-gray-700 text-xl leading-none">
                            &times;
                        </a>

                        @include('admin.help.create-article')
                    </div>
                </div>
            @endif

            {{-- ============== MODAL EDIT ARTIKEL (FLOATING CARD) ============== --}}
            @php
                $editId = request('edit');
                $articleToEdit = $editId ? $articles->firstWhere('id', $editId) : null;
            @endphp

            @if($articleToEdit)
                <div class="fixed inset-0 bg-black/40 backdrop-blur-sm flex items-center justify-center z-50">
                    <div class="bg-white rounded-3xl shadow-2xl w-full max-w-2xl mx-4 p-6 relative">
                        {{-- Tombol close --}}
                        <a href="{{ route('admin.help.index') }}"
                           class="absolute top-3 right-4 text-gray-400 hover:text-gray-700 text-xl leading-none">
                            &times;
                        </a>

                        @include('admin.help.edit-article', ['article' => $articleToEdit])
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
