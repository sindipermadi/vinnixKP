{{-- resources/views/admin/forum/categories/index.blade.php --}}
<x-app-layout>
    <div class="py-6 bg-[#f3f5fb] min-h-screen">
        <div
            x-data="{
                sidebarOpen: false,
                showDeleteConfirm: false,
                deleteFormId: null,
                deleteCategoryName: '',
                showCreateModal: {{ $showCreate ? 'true' : 'false' }},
                showEditModal: {{ $showEdit ? 'true' : 'false' }}
            }"
            class="w-full px-4 sm:px-6 lg:px-10 relative"
        >
            {{-- TOP BAR --}}
            <div class="mb-8 space-y-3 md:space-y-0 md:flex md:items-center md:justify-between md:gap-6">
                <div class="flex items-center gap-3">
                    {{-- HAMBURGER (MOBILE) --}}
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

                    {{-- V WORKSHOP – Admin --}}
                    <div class="text-lg md:text-xl font-extrabold tracking-wide text-blue-500 whitespace-nowrap">
                        V WORKSHOP <span class="text-gray-500">– Admin</span>
                    </div>
                </div>

                {{-- SEARCH + HELP --}}
                <div class="flex items-center gap-4 md:flex-1">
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

            @php
                /** @var \App\Models\User|null $admin */
                $admin = auth()->user();
            @endphp

            {{-- OVERLAY MOBILE UNTUK SIDEBAR --}}
            <div
                x-show="sidebarOpen"
                x-transition.opacity
                @click="sidebarOpen = false"
                class="fixed inset-0 bg-black/40 z-30 lg:hidden"
            ></div>

            <div class="flex gap-6 lg:gap-8">
                {{-- SIDEBAR ADMIN FINAL --}}
                @include('admin.partials.sidebar')

                {{-- MAIN CONTENT --}}
                <main class="flex-1 space-y-6">
                    {{-- HEADER PAGE --}}
                    <div class="flex items-center justify-between mb-2">
                        <div>
                            <h1 class="text-2xl font-semibold text-gray-800">
                                Forum Categories
                            </h1>
                            <p class="text-sm text-gray-500">
                                Kelola kategori forum yang digunakan oleh mentor & student.
                            </p>
                        </div>

                        <a href="{{ route('admin.forum-categories.index', ['create' => 1]) }}"
                           class="inline-flex items-center px-4 py-2 rounded-full bg-blue-500 text-white text-sm font-semibold hover:bg-blue-600">
                            + Tambah Kategori
                        </a>
                    </div>

                    {{-- ALERT SUKSES --}}
                    @if (session('success'))
                        <div class="mb-4 rounded-lg bg-green-50 border border-green-200 px-4 py-3 text-sm text-green-800">
                            {{ session('success') }}
                        </div>
                    @endif

                    {{-- TABLE CATEGORIES --}}
                    <div class="bg-white rounded-2xl shadow-md overflow-hidden">
                        <table class="min-w-full text-sm">
                            <thead class="bg-gray-50 border-b">
                                <tr>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600">#</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Nama Kategori</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Dibuat Pada</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($categories as $cat)
                                    <tr class="border-b last:border-b-0 hover:bg-gray-50">
                                        <td class="px-4 py-3">
                                            {{ $loop->iteration }}
                                        </td>
                                        <td class="px-4 py-3 font-semibold text-gray-800">
                                            {{ $cat->name }}
                                        </td>
                                        <td class="px-4 py-3 text-gray-500">
                                            {{ $cat->created_at?->format('d M Y H:i') }}
                                        </td>
                                        <td class="px-4 py-3">
                                            <div class="flex items-center gap-2">
                                                {{-- Edit --}}
                                                <a href="{{ route('admin.forum-categories.edit', $cat) }}"
                                                   class="inline-flex px-3 py-1 rounded-full border border-blue-500 text-blue-600 text-xs font-semibold hover:bg-blue-50">
                                                    Edit
                                                </a>

                                                {{-- Delete (MODERN CONFIRM) --}}
                                                <form
                                                    id="delete-category-{{ $cat->id }}"
                                                    action="{{ route('admin.forum-categories.destroy', $cat) }}"
                                                    method="POST"
                                                >
                                                    @csrf
                                                    @method('DELETE')
                                                    <button
                                                        type="button"
                                                        class="inline-flex px-3 py-1 rounded-full border border-red-500 text-red-600 text-xs font-semibold hover:bg-red-50"
                                                        @click="
                                                            showDeleteConfirm = true;
                                                            deleteFormId = 'delete-category-{{ $cat->id }}';
                                                            deleteCategoryName = '{{ addslashes($cat->name) }}';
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
                                            Belum ada kategori.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </main>
            </div>

            {{-- MODERN DELETE CONFIRM --}}
            <div
                x-show="showDeleteConfirm"
                x-transition.opacity
                class="fixed inset-0 z-50 flex items-center justify-center bg-black/40"
                style="display: none;"
            >
                <div
                    x-transition
                    class="bg-white rounded-3xl shadow-2xl max-w-sm w-full mx-4 p-6"
                >
                    <h2 class="text-base font-semibold text-gray-900 mb-1">
                        Hapus Kategori?
                    </h2>
                    <p class="text-sm text-gray-600 mb-4">
                        Yakin ingin menghapus kategori
                        <span class="font-semibold" x-text="deleteCategoryName"></span>?
                        Tindakan ini tidak dapat dibatalkan.
                    </p>

                    <div class="flex justify-end gap-2 mt-4">
                        <button
                            type="button"
                            class="px-4 py-2 rounded-full border border-gray-300 text-sm text-gray-700 hover:bg-gray-50"
                            @click="showDeleteConfirm = false; deleteFormId = null; deleteCategoryName = ''"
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

            {{-- MODAL CREATE --}}
            @if($showCreate || old('mode') === 'create')
                <div
                    x-show="showCreateModal"
                    x-transition.opacity
                    class="fixed inset-0 z-40 flex items-center justify-center bg-black/40 backdrop-blur-sm"
                >
                    <div
                        x-transition
                        class="bg-white rounded-3xl shadow-2xl max-w-md w-full mx-4 p-6 relative"
                    >
                        {{-- Tombol close --}}
                        <a href="{{ route('admin.forum-categories.index') }}"
                           class="absolute top-3 right-4 text-gray-400 hover:text-gray-700 text-xl leading-none">
                            &times;
                        </a>

                        @include('admin.forum.categories.create')
                    </div>
                </div>
            @endif

            {{-- MODAL EDIT --}}
            @if(($showEdit || old('mode') === 'edit') && $editingCategory)
                <div
                    x-show="showEditModal"
                    x-transition.opacity
                    class="fixed inset-0 z-40 flex items-center justify-center bg-black/40 backdrop-blur-sm"
                >
                    <div
                        x-transition
                        class="bg-white rounded-3xl shadow-2xl max-w-md w-full mx-4 p-6 relative"
                    >
                        {{-- Tombol close --}}
                        <a href="{{ route('admin.forum-categories.index') }}"
                           class="absolute top-3 right-4 text-gray-400 hover:text-gray-700 text-xl leading-none">
                            &times;
                        </a>

                        @include('admin.forum.categories.edit', ['forumCategory' => $editingCategory])
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
