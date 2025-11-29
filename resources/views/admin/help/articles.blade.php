{{-- resources/views/admin/help/articles.blade.php --}}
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
            {{-- TOP BAR --}}
            <div class="mb-8 space-y-3 md:space-y-0 md:flex md:items-center md:justify-between md:gap-6">
                <div class="flex items-center gap-3">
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
                        <span class="text-xs md:text-sm font-semibold text-gray-400">
                            Help
                        </span>
                    </div>
                </div>
            </div>

            {{-- overlay sidebar mobile --}}
            <div
                x-show="sidebarOpen"
                x-transition.opacity
                @click="sidebarOpen = false"
                class="fixed inset-0 bg-black/40 z-30 lg:hidden"
            ></div>

            <div class="flex gap-6 lg:gap-8">
                @include('admin.partials.sidebar')

                <main class="flex-1 space-y-6">
                    <div class="flex items-center justify-between mb-2">
                        <div>
                            <h1 class="text-2xl font-semibold text-gray-800">
                                Kategori: {{ $category->name }}
                            </h1>
                            <p class="text-sm text-gray-500">
                                Artikel help di kategori ini.
                            </p>
                        </div>

                        <a href="{{ route('admin.help.create', $category->id) }}"
                           class="inline-flex items-center px-4 py-2 rounded-full bg-blue-500 text-white text-sm font-semibold hover:bg-blue-600">
                            + Tambah Artikel
                        </a>
                    </div>

                    <div class="bg-white rounded-2xl shadow-md overflow-hidden">
                        @if ($category->articles->count() === 0)
                            <p class="px-4 py-6 text-sm text-gray-500">
                                Belum ada artikel.
                            </p>
                        @else
                            <table class="min-w-full text-sm">
                                <tbody>
                                    @foreach ($category->articles as $article)
                                        <tr class="border-b last:border-b-0 hover:bg-gray-50">
                                            <td class="px-4 py-3">
                                                <span class="font-semibold text-gray-800">
                                                    {{ $article->title }}
                                                </span>
                                            </td>
                                            <td class="px-4 py-3 text-right">
                                                <div class="flex justify-end items-center gap-2">
                                                    <a href="{{ route('admin.help.edit', $article->id) }}"
                                                       class="inline-flex px-3 py-1 rounded-full border border-blue-500 text-blue-600 text-xs font-semibold hover:bg-blue-50">
                                                        Edit
                                                    </a>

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
                                    @endforeach
                                </tbody>
                            </table>
                        @endif
                    </div>

                    <div>
                        <a href="{{ route('admin.help.index') }}"
                           class="inline-flex text-xs md:text-sm text-gray-500 hover:text-blue-600">
                            &larr; Kembali ke semua artikel
                        </a>
                    </div>
                </main>
            </div>

            {{-- modal hapus --}}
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
        </div>
    </div>
</x-app-layout>
