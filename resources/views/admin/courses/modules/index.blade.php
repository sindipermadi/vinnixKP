{{-- resources/views/admin/courses/modules/index.blade.php --}}
<x-app-layout>
    <div class="py-6 bg-[#f3f5fb] min-h-screen">
        <div
            x-data="{
                sidebarOpen: false,
                showCreate: {{ request('create') ? 'true' : 'false' }},
                editModuleId: {{ request('edit') ? (int) request('edit') : 'null' }},
            }"
            class="w-full px-4 sm:px-6 lg:px-10 relative"
        >
            {{-- TOP BAR (copy dari admin layout) --}}
            @php
                $admin = auth()->user();
                $today = \Carbon\Carbon::now()->translatedFormat('d F Y');
            @endphp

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

            {{-- OVERLAY MOBILE SAAT SIDEBAR BUKA --}}
            <div
                x-show="sidebarOpen"
                x-transition.opacity
                @click="sidebarOpen = false"
                class="fixed inset-0 bg-black/40 z-30 lg:hidden"
            ></div>

            <div class="flex gap-6 lg:gap-8">
                {{-- SIDEBAR ADMIN --}}
                @include('admin.partials.sidebar')

                {{-- MAIN CONTENT --}}
                <main class="flex-1 space-y-6">
                    <div class="flex items-center justify-between mb-2">
                        <div>
                            <h1 class="text-2xl font-semibold text-gray-800">
                                Modules – {{ $course->title }}
                            </h1>
                            <p class="text-sm text-gray-500">
                                Kelola step pembelajaran di course ini.
                            </p>
                        </div>

                        <a href="{{ route('admin.courses.modules.index', [$course, 'create' => 1]) }}"
                           class="inline-flex items-center px-4 py-2 rounded-full bg-blue-500 text-white text-sm font-semibold hover:bg-blue-600">
                            + Tambah Module
                        </a>
                    </div>

                    @if(session('status'))
                        <div class="mb-4 rounded-lg bg-green-50 border border-green-200 px-4 py-3 text-sm text-green-800">
                            {{ session('status') }}
                        </div>
                    @endif

                    <div class="bg-white rounded-2xl shadow-md overflow-hidden">
                        <table class="min-w-full text-sm">
                            <thead class="bg-gray-50 border-b">
                                <tr>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Urutan</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Judul</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Tipe</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($modules as $module)
                                    <tr class="border-b last:border-b-0 hover:bg-gray-50">
                                        <td class="px-4 py-3">{{ $module->position }}</td>
                                        <td class="px-4 py-3 font-semibold text-gray-800">
                                            {{ $module->title }}
                                        </td>
                                        <td class="px-4 py-3 capitalize text-gray-600">
                                            {{ $module->content_type }}
                                        </td>
                                        <td class="px-4 py-3">
                                            <div class="flex items-center gap-2">
                                                <a href="{{ route('admin.courses.modules.index', [$course, 'edit' => $module->id]) }}"
                                                   class="inline-flex px-3 py-1 rounded-full border border-blue-500 text-blue-600 text-xs font-semibold hover:bg-blue-50">
                                                    Edit
                                                </a>

                                                <form method="POST"
                                                      action="{{ route('admin.courses.modules.destroy', [$course, $module]) }}"
                                                      onsubmit="return confirm('Hapus module ini?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                            class="inline-flex px-3 py-1 rounded-full border border-red-500 text-red-600 text-xs font-semibold hover:bg-red-50">
                                                        Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-4 py-6 text-center text-sm text-gray-500">
                                            Belum ada module.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </main>
            </div>

            {{-- MODAL CREATE --}}
            <template x-if="showCreate">
                <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm">
                    <div class="bg-white rounded-3xl shadow-2xl w-full max-w-xl mx-4 p-6 relative">
                        <a href="{{ route('admin.courses.modules.index', $course) }}"
                           class="absolute top-3 right-4 text-gray-400 hover:text-gray-700 text-xl">&times;</a>

                        <h2 class="text-lg font-semibold text-gray-900 mb-4">Tambah Module</h2>

                        <form method="POST" action="{{ route('admin.courses.modules.store', $course) }}" class="space-y-4">
                            @csrf
                            <div>
                                <label class="text-sm font-medium text-gray-700">Judul Module</label>
                                <input type="text" name="title"
                                       class="mt-1 w-full rounded-full border-gray-300 shadow-sm focus:ring-blue-500 text-sm px-4"
                                       required>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="text-sm font-medium text-gray-700">Tipe Konten</label>
                                    <select name="content_type"
                                            class="mt-1 w-full rounded-full border-gray-300 shadow-sm focus:ring-blue-500 text-sm px-3 py-2">
                                        <option value="text">Teks</option>
                                        <option value="video">Video</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="text-sm font-medium text-gray-700">Link Video (opsional)</label>
                                    <input type="text" name="video_url"
                                           class="mt-1 w-full rounded-full border-gray-300 shadow-sm focus:ring-blue-500 text-sm px-4"
                                           placeholder="https://youtube.com/...">
                                </div>
                            </div>

                            <div>
                                <label class="text-sm font-medium text-gray-700">Konten Teks</label>
                                <textarea name="content" rows="5"
                                          class="mt-1 w-full rounded-2xl border-gray-300 shadow-sm focus:ring-blue-500 text-sm px-4 py-2"
                                          placeholder="Tulis materi pembelajaran di sini..."></textarea>
                            </div>

                            <div class="flex justify-end gap-3 pt-2">
                                <a href="{{ route('admin.courses.modules.index', $course) }}"
                                   class="px-4 py-2 rounded-full border text-gray-600 bg-gray-50 hover:bg-gray-100 text-sm">
                                    Batal
                                </a>
                                <button type="submit"
                                        class="px-5 py-2 rounded-full bg-blue-500 text-white text-sm font-semibold hover:bg-blue-600">
                                    Simpan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </template>

            {{-- MODAL EDIT --}}
            @if(request('edit'))
                @php
                    $editingModule = $modules->firstWhere('id', (int) request('edit'));
                @endphp
                @if($editingModule)
                    <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm">
                        <div class="bg-white rounded-3xl shadow-2xl w-full max-w-xl mx-4 p-6 relative">
                            <a href="{{ route('admin.courses.modules.index', $course) }}"
                               class="absolute top-3 right-4 text-gray-400 hover:text-gray-700 text-xl">&times;</a>

                            <h2 class="text-lg font-semibold text-gray-900 mb-4">Edit Module</h2>

                            <form method="POST" action="{{ route('admin.courses.modules.update', [$course, $editingModule]) }}" class="space-y-4">
                                @csrf
                                @method('PUT')

                                <div>
                                    <label class="text-sm font-medium text-gray-700">Judul Module</label>
                                    <input type="text" name="title"
                                           value="{{ old('title', $editingModule->title) }}"
                                           class="mt-1 w-full rounded-full border-gray-300 shadow-sm focus:ring-blue-500 text-sm px-4"
                                           required>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="text-sm font-medium text-gray-700">Tipe Konten</label>
                                        <select name="content_type"
                                                class="mt-1 w-full rounded-full border-gray-300 shadow-sm focus:ring-blue-500 text-sm px-3 py-2">
                                            <option value="text" @selected(old('content_type', $editingModule->content_type) === 'text')>Teks</option>
                                            <option value="video" @selected(old('content_type', $editingModule->content_type) === 'video')>Video</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="text-sm font-medium text-gray-700">Link Video (opsional)</label>
                                        <input type="text" name="video_url"
                                               value="{{ old('video_url', $editingModule->video_url) }}"
                                               class="mt-1 w-full rounded-full border-gray-300 shadow-sm focus:ring-blue-500 text-sm px-4"
                                               placeholder="https://youtube.com/...">
                                    </div>
                                </div>

                                <div>
                                    <label class="text-sm font-medium text-gray-700">Konten Teks</label>
                                    <textarea name="content" rows="5"
                                              class="mt-1 w-full rounded-2xl border-gray-300 shadow-sm focus:ring-blue-500 text-sm px-4 py-2"
                                    >{{ old('content', $editingModule->content) }}</textarea>
                                </div>

                                <div class="flex justify-end gap-3 pt-2">
                                    <a href="{{ route('admin.courses.modules.index', $course) }}"
                                       class="px-4 py-2 rounded-full border text-gray-600 bg-gray-50 hover:bg-gray-100 text-sm">
                                        Batal
                                    </a>
                                    <button type="submit"
                                            class="px-5 py-2 rounded-full bg-blue-500 text-white text-sm font-semibold hover:bg-blue-600">
                                        Update
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                @endif
            @endif
        </div>
    </div>
</x-app-layout>
