{{-- resources/views/mentor/courses/modules/index.blade.php --}}
<x-app-layout>
    <div class="py-4 bg-[#f3f5fb] min-h-screen">
        <div
            x-data="{ sidebarOpen: false }"
            class="w-full px-4 sm:px-6 lg:px-10"
        >
            {{-- TOP BAR --}}
            <div class="mb-4 flex items-center justify-between gap-4">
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

                    {{-- LOGO TEXT --}}
                    <div class="text-lg md:text-xl font-extrabold tracking-wide text-blue-500 whitespace-nowrap">
                        V WORKSHOP
                    </div>
                </div>

                {{-- Search bar -> Help center mentor --}}
                <div class="hidden md:flex items-center gap-3">
                    <form
                        method="GET"
                        action="{{ route('mentor.help.index') }}"
                        class="relative w-72 lg:w-96"
                    >
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                 fill="none" stroke="currentColor" stroke-width="2"
                                 class="w-4 h-4">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M21 21l-4.35-4.35M10.5 18a7.5 7.5 0 100-15 7.5 7.5 0 000 15z" />
                            </svg>
                        </span>
                        <input
                            type="text"
                            name="q"
                            class="w-full pl-10 pr-4 py-2 rounded-full bg-white shadow-sm text-xs md:text-sm border border-transparent focus:border-blue-300 focus:ring-1 focus:ring-blue-300 outline-none"
                            placeholder="Cari panduan untuk mentor..."
                        >
                    </form>

                    <a href="{{ route('mentor.help.index') }}"
                       class="text-xs md:text-sm text-blue-600 hover:underline">
                        Help Center
                    </a>
                </div>
            </div>

            {{-- OVERLAY (MOBILE) --}}
            <div
                x-show="sidebarOpen"
                x-transition.opacity
                @click="sidebarOpen = false"
                class="fixed inset-0 bg-black/40 z-30 lg:hidden"
            ></div>

            <div class="flex gap-6 lg:gap-8">
                {{-- SIDEBAR MENTOR --}}
                @include('mentor.partials.sidebar')

                {{-- MAIN CONTENT --}}
                <main class="flex-1 ml-0 lg:ml-0 space-y-4">
                    {{-- Header halaman --}}
                    <section class="flex flex-col md:flex-row md:items-center md:justify-between gap-2">
                        <div>
                            <p class="text-xs text-gray-500">Kelola modul</p>
                            <h1 class="text-2xl md:text-3xl font-bold text-gray-900">
                                {{ $course->title }}
                            </h1>
                            <p class="text-xs md:text-sm text-gray-500">
                                Tambah, edit, dan urutkan modul pembelajaran untuk course ini.
                            </p>
                        </div>

                        <a href="{{ route('mentor.courses.index') }}"
                           class="text-xs md:text-sm text-blue-600 hover:underline">
                            ← Kembali ke My Courses
                        </a>
                    </section>

                    {{-- Flash status --}}
                    @if(session('status'))
                        <div class="rounded-xl bg-green-50 border border-green-200 px-4 py-3 text-sm text-green-800">
                            {{ session('status') }}
                        </div>
                    @endif

                    <section class="grid grid-cols-1 lg:grid-cols-3 gap-4">
                        {{-- List modul (2 kolom kiri) --}}
                        <div class="lg:col-span-2 bg-white rounded-3xl shadow-md border border-blue-50 p-5">
                            <h2 class="text-sm md:text-base font-semibold text-gray-900 mb-3">
                                Daftar Modul
                            </h2>

                            @if($modules->count())
                                <ol class="space-y-2">
                                    @foreach($modules as $m)
                                        <li class="flex items-center justify-between gap-2 px-3 py-2 rounded-2xl border border-gray-200 bg-gray-50">
                                            <div>
                                                <p class="text-sm font-semibold text-gray-900">
                                                    {{ $m->position }}. {{ $m->title }}
                                                </p>
                                                <p class="text-[11px] text-gray-500">
                                                    Tipe:
                                                    {{ $m->content_type === 'video' ? 'Video / Link' : 'Teks' }}
                                                    @if($m->is_published)
                                                        • <span class="text-green-600 font-semibold">Published</span>
                                                    @else
                                                        • <span class="text-gray-400">Draft</span>
                                                    @endif
                                                </p>
                                            </div>
                                            <div class="flex items-center gap-2">
                                                <a href="{{ route('mentor.courses.modules.index', [$course, 'edit' => $m->id]) }}"
                                                   class="px-3 py-1 rounded-full border border-blue-500 text-blue-600 text-[11px] font-semibold hover:bg-blue-50">
                                                    Edit
                                                </a>

                                                <form
                                                    action="{{ route('mentor.courses.modules.destroy', [$course, $m]) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Hapus modul ini?');"
                                                >
                                                    @csrf
                                                    @method('DELETE')
                                                    <button
                                                        type="submit"
                                                        class="px-3 py-1 rounded-full border border-red-500 text-red-600 text-[11px] font-semibold hover:bg-red-50">
                                                        Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        </li>
                                    @endforeach
                                </ol>
                            @else
                                <p class="text-sm text-gray-500 italic">
                                    Belum ada modul untuk course ini.
                                </p>
                            @endif
                        </div>

                        {{-- Form tambah / edit modul (1 kolom kanan) --}}
                        <div class="bg-white rounded-3xl shadow-md border border-blue-50 p-5">
                            @if(isset($editingModule) && $editingModule)
                                <h2 class="text-sm md:text-base font-semibold text-gray-900 mb-2">
                                    Edit Modul
                                </h2>
                                <p class="text-[11px] text-gray-500 mb-3">
                                    Ubah judul, tipe konten, dan isi materi modul.
                                </p>

                                <form
                                    method="POST"
                                    action="{{ route('mentor.courses.modules.update', [$course, $editingModule]) }}"
                                    class="space-y-3"
                                >
                                    @csrf
                                    @method('PUT')
                                    <div>
                                        <label class="block text-xs font-medium text-gray-700 mb-1">
                                            Judul Modul
                                        </label>
                                        <input
                                            type="text"
                                            name="title"
                                            value="{{ old('title', $editingModule->title) }}"
                                            class="w-full rounded-md border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm"
                                            required
                                        >
                                    </div>

                                    <div>
                                        <label class="block text-xs font-medium text-gray-700 mb-1">
                                            Tipe Konten
                                        </label>
                                        <select
                                            name="content_type"
                                            class="w-full rounded-md border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm"
                                            required
                                        >
                                            <option value="text" @selected(old('content_type', $editingModule->content_type) === 'text')>
                                                Teks / Artikel
                                            </option>
                                            <option value="video" @selected(old('content_type', $editingModule->content_type) === 'video')>
                                                Video (YouTube / link lain)
                                            </option>
                                        </select>
                                    </div>

                                    <div>
                                        <label class="block text-xs font-medium text-gray-700 mb-1">
                                            URL Video (jika tipe = Video)
                                        </label>
                                        <input
                                            type="text"
                                            name="video_url"
                                            value="{{ old('video_url', $editingModule->video_url) }}"
                                            class="w-full rounded-md border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm"
                                            placeholder="https://youtube.com/..."
                                        >
                                    </div>

                                    <div>
                                        <label class="block text-xs font-medium text-gray-700 mb-1">
                                            Konten Teks
                                        </label>
                                        <textarea
                                            name="content"
                                            rows="5"
                                            class="w-full rounded-md border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm"
                                            placeholder="Tulis materi teks di sini..."
                                        >{{ old('content', $editingModule->content) }}</textarea>
                                    </div>

                                    <div class="flex items-center justify-between gap-2">
                                        <div class="flex items-center gap-2">
                                            <label class="flex items-center gap-2 text-xs text-gray-700">
                                                <input
                                                    type="checkbox"
                                                    name="is_published"
                                                    value="1"
                                                    class="rounded border-gray-300 text-blue-600"
                                                    @checked(old('is_published', $editingModule->is_published))
                                                >
                                                Published
                                            </label>
                                        </div>

                                        <div class="flex items-center gap-2 text-xs">
                                            <span class="text-gray-500">Urutan</span>
                                            <input
                                                type="number"
                                                name="position"
                                                value="{{ old('position', $editingModule->position) }}"
                                                class="w-16 rounded-md border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 text-xs"
                                                min="1"
                                            >
                                        </div>
                                    </div>

                                    <div class="flex justify-end gap-2 pt-2">
                                        <a href="{{ route('mentor.courses.modules.index', $course) }}"
                                           class="px-4 py-2 rounded-full border text-gray-600 bg-gray-50 hover:bg-gray-100 text-xs">
                                            Batal edit
                                        </a>
                                        <button
                                            type="submit"
                                            class="px-5 py-2 rounded-full bg-blue-500 text-white text-xs font-semibold hover:bg-blue-600"
                                        >
                                            Simpan Perubahan
                                        </button>
                                    </div>
                                </form>
                            @else
                                <h2 class="text-sm md:text-base font-semibold text-gray-900 mb-2">
                                    Tambah Modul Baru
                                </h2>
                                <p class="text-[11px] text-gray-500 mb-3">
                                    Modul akan muncul berurutan sesuai urutan dibuat.
                                </p>

                                <form
                                    method="POST"
                                    action="{{ route('mentor.courses.modules.store', $course) }}"
                                    class="space-y-3"
                                >
                                    @csrf

                                    <div>
                                        <label class="block text-xs font-medium text-gray-700 mb-1">
                                            Judul Modul
                                        </label>
                                        <input
                                            type="text"
                                            name="title"
                                            value="{{ old('title') }}"
                                            class="w-full rounded-md border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm"
                                            required
                                        >
                                    </div>

                                    <div>
                                        <label class="block text-xs font-medium text-gray-700 mb-1">
                                            Tipe Konten
                                        </label>
                                        <select
                                            name="content_type"
                                            class="w-full rounded-md border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm"
                                            required
                                        >
                                            <option value="text" @selected(old('content_type') === 'text')>
                                                Teks / Artikel
                                            </option>
                                            <option value="video" @selected(old('content_type') === 'video')>
                                                Video (YouTube / link lain)
                                            </option>
                                        </select>
                                    </div>

                                    <div>
                                        <label class="block text-xs font-medium text-gray-700 mb-1">
                                            URL Video (jika tipe = Video)
                                        </label>
                                        <input
                                            type="text"
                                            name="video_url"
                                            value="{{ old('video_url') }}"
                                            class="w-full rounded-md border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm"
                                            placeholder="https://youtube.com/..."
                                        >
                                    </div>

                                    <div>
                                        <label class="block text-xs font-medium text-gray-700 mb-1">
                                            Konten Teks
                                        </label>
                                        <textarea
                                            name="content"
                                            rows="5"
                                            class="w-full rounded-md border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm"
                                            placeholder="Tulis materi teks di sini..."
                                        >{{ old('content') }}</textarea>
                                    </div>

                                    <div class="flex justify-end pt-2">
                                        <button
                                            type="submit"
                                            class="px-5 py-2 rounded-full bg-blue-500 text-white text-xs font-semibold hover:bg-blue-600"
                                        >
                                            Simpan Modul
                                        </button>
                                    </div>
                                </form>
                            @endif
                        </div>
                    </section>
                </main>
            </div>
        </div>
    </div>
</x-app-layout>
