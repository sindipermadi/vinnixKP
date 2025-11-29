{{-- resources/views/student/forum/index.blade.php --}}
<x-app-layout>
    <div class="py-4 bg-[#f3f5fb] min-h-screen">
        <div
    x-data="{
        sidebarOpen: false,
        activeTab: 'events',
        showCreateModal: {{ request()->has('create') ? 'true' : 'false' }}
    }"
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

                    <div class="text-lg md:text-xl font-extrabold tracking-wide text-blue-500 whitespace-nowrap">
                        V WORKSHOP
                    </div>
                </div>

                {{-- SEARCH --}}
                <div class="flex-1 max-w-3xl mx-2">
                    <form method="GET" action="{{ route('student.forum.index') }}">
                        {{-- keep category & status pas search --}}
                        <input type="hidden" name="category" value="{{ request('category') }}">
                        <input type="hidden" name="status" value="{{ request('status') }}">

                        <div
                            class="flex items-center bg-white rounded-full px-5 py-2 shadow
                                   focus-within:ring-2 focus-within:ring-blue-300"
                        >
                            <svg class="w-4 h-4 text-gray-400 mr-3" xmlns="http://www.w3.org/2000/svg"
                                 fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M21 21l-4.35-4.35M10.5 18a7.5 7.5 0 100-15 7.5 7.5 0 000 15z" />
                            </svg>
                            <input
                                type="text"
                                name="search"
                                value="{{ request('search') }}"
                                class="flex-1 bg-transparent border-none focus:ring-0 text-sm placeholder-gray-400"
                                placeholder="Cari diskusi, topik, atau judul thread..."
                            >
                        </div>
                    </form>
                </div>

                {{-- HELP --}}
                <div class="whitespace-nowrap hidden sm:block">
                    @if (Route::has('student.help.index'))
                        <a href="{{ route('student.help.index') }}"
                           class="text-xs md:text-sm font-semibold text-gray-800 hover:text-blue-600">
                            Help
                        </a>
                    @else
                        <span class="text-xs md:text-sm font-semibold text-gray-400">Help</span>
                    @endif
                </div>
            </div>

            {{-- OVERLAY MOBILE SAAT SIDEBAR BUKA --}}
            <div
                x-show="sidebarOpen"
                x-transition.opacity
                @click="sidebarOpen = false"
                class="fixed inset-0 bg-black/40 z-30 lg:hidden"
            ></div>

            <div class="flex items-start gap-6 lg:gap-8">
                {{-- SIDEBAR KIRI: pakai partial biar sama dengan page lain --}}
                @include('student.partials.sidebar')

                {{-- KONTEN KANAN --}}
                <main class="flex-1 ml-0 lg:ml-0">
                    @if(session('success'))
                        <div class="mb-4 bg-green-50 border border-green-200 text-green-700 text-sm px-4 py-3 rounded-2xl">
                            {{ session('success') }}
                        </div>
                    @endif

                    {{-- HEADER --}}
                    <section class="mb-4">
                        <h1 class="text-2xl md:text-3xl font-bold text-gray-900">Forum</h1>
                        <p class="text-sm text-gray-500">
                            Ruang diskusi dengan mentor dan mahasiswa lain. Pilih topik forum, lihat thread, dan kirim balasan.
                        </p>
                    </section>

{{-- KARTU UTAMA (mengambang / card) --}}
<section class="mt-2">
    <div class="bg-white rounded-3xl shadow-md border border-blue-100 
                p-4 md:p-6 max-w-6xl mx-auto flex flex-col">

        {{-- TOP BAR DALAM CARD: TAB + STATUS + BUTTON BUAT THREAD --}}
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3 mb-4">
            {{-- Tabs Events/Members --}}
            <div class="inline-flex rounded-full bg-blue-50 p-1">
                <button
                    type="button"
                    @click="activeTab = 'events'"
                    :class="activeTab === 'events'
                        ? 'px-4 py-1.5 text-xs md:text-sm rounded-full bg-white shadow font-semibold text-gray-900'
                        : 'px-4 py-1.5 text-xs md:text-sm rounded-full text-gray-500'"
                >
                    Events
                </button>
                <button
                    type="button"
                    @click="activeTab = 'members'"
                    :class="activeTab === 'members'
                        ? 'px-4 py-1.5 text-xs md:text-sm rounded-full bg-white shadow font-semibold text-gray-900'
                        : 'px-4 py-1.5 text-xs md:text-sm rounded-full text-gray-500'"
                >
                    Members
                </button>
            </div>

            {{-- Status filter --}}
            <div class="flex items-center gap-2 text-[11px] md:text-xs">
                <span class="text-gray-500 mr-1">Status:</span>
                @php
                    $baseQuery = request()->except('status', 'page');
                @endphp
                <a href="{{ route('student.forum.index', $baseQuery) }}"
                   class="px-3 py-1 rounded-full border text-xs
                          {{ request('status') ? 'text-gray-500 border-gray-200' : 'bg-blue-500 text-white border-blue-500' }}">
                    All
                </a>
                <a href="{{ route('student.forum.index', array_merge($baseQuery, ['status' => 'open'])) }}"
                   class="px-3 py-1 rounded-full border text-xs
                          {{ request('status') === 'open' ? 'bg-blue-500 text-white border-blue-500' : 'text-gray-500 border-gray-200' }}">
                    Open
                </a>
                <a href="{{ route('student.forum.index', array_merge($baseQuery, ['status' => 'solved'])) }}"
                   class="px-3 py-1 rounded-full border text-xs
                          {{ request('status') === 'solved' ? 'bg-blue-500 text-white border-blue-500' : 'text-gray-500 border-gray-200' }}">
                    Solved
                </a>
            </div>

            {{-- Button Buat Thread -> buka modal di halaman ini (pakai ?create=1) --}}
            <div>
                <a href="{{ route('student.forum.index', array_merge(request()->except('page'), ['create' => 1])) }}"
                   class="inline-flex items-center px-4 py-1.5 rounded-full bg-blue-500 text-white text-xs md:text-sm font-semibold shadow hover:bg-blue-600">
                    + Buat Thread
                </a>
            </div>
        </div>

        {{-- TAB EVENTS: LIST THREAD --}}
        <div x-show="activeTab === 'events'">
            <div class="grid grid-cols-1 md:grid-cols-[260px,minmax(0,1fr)] gap-4 md:gap-6 items-start">
                {{-- KOLOM TOPIC --}}
                <div class="bg-blue-50 rounded-2xl p-3 md:p-4">
                    <h3 class="text-xs font-semibold text-gray-700 mb-2">Topic</h3>

                    <div class="space-y-2 text-xs">
                        {{-- General (semua) --}}
                        <a href="{{ route('student.forum.index') }}"
                           class="block w-full text-left px-3 py-2 rounded-full
                                  {{ request('category') ? 'bg-white text-gray-700' : 'bg-blue-500 text-white font-semibold shadow' }}">
                            General (Semua)
                        </a>

                        @foreach($categories as $cat)
                            <a href="{{ route('student.forum.index', array_merge(request()->except('page'), ['category' => $cat->id])) }}"
                               class="block w-full text-left px-3 py-2 rounded-full
                                      {{ request('category') == $cat->id ? 'bg-blue-500 text-white font-semibold shadow' : 'bg-white text-gray-700' }}">
                                {{ $cat->name }}
                            </a>
                        @endforeach
                    </div>

                    <button
                        type="button"
                        onclick="window.location='{{ route('student.forum.index') }}'"
                        class="mt-4 w-full px-3 py-2 rounded-full bg-blue-500 text-white text-xs font-semibold">
                        Back
                    </button>
                </div>

                {{-- KOLOM LIST THREAD --}}
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <div>
                            <h3 class="text-sm font-semibold text-gray-800">
                                General Discussion
                            </h3>
                            <p class="text-[11px] text-gray-500">
                                {{ $threads->total() }} thread ditemukan.
                            </p>
                        </div>
                    </div>

                    <div class="divide-y divide-gray-100">
                        @forelse($threads as $thread)
                            <a href="{{ route('student.forum.show', $thread->id) }}"
                               class="flex items-center gap-3 py-3 hover:bg-gray-50 rounded-2xl px-2 transition">
                                {{-- Avatar --}}
                                <div class="w-9 h-9 rounded-full bg-blue-100 flex items-center justify-center text-[11px] font-semibold text-blue-700">
                                    {{ \Illuminate\Support\Str::of($thread->user->name)->split('/\s+/')->map(fn($p) => mb_substr($p,0,1))->implode('') }}
                                </div>

                                <div class="flex-1">
                                    <div class="flex items-center gap-2">
                                        <p class="text-sm font-semibold text-gray-800">
                                            {{ $thread->title }}
                                        </p>
                                        @if($thread->status === 'solved')
                                            <span class="px-2 py-0.5 rounded-full bg-green-50 text-[10px] font-semibold text-green-700 border border-green-200">
                                                SOLVED
                                            </span>
                                        @endif
                                    </div>
                                    <p class="text-[11px] text-gray-500 line-clamp-1">
                                        {{ \Illuminate\Support\Str::limit(strip_tags($thread->body), 80) }}
                                    </p>
                                    <p class="text-[11px] text-gray-400 mt-0.5">
                                        {{ $thread->user->name }} • {{ $thread->category->name }}
                                    </p>
                                </div>

                                <div class="text-[11px] text-gray-400">
                                    {{ $thread->created_at?->diffForHumans() }}
                                </div>
                            </a>
                        @empty
                            <p class="text-xs text-gray-500 py-4">
                                Belum ada thread di kategori ini.
                            </p>
                        @endforelse
                    </div>

                    <div class="mt-3">
                        {{ $threads->links() }}
                    </div>
                </div>
            </div>
        </div>

        {{-- TAB MEMBERS --}}
        <div x-show="activeTab === 'members'">
            <h3 class="text-sm font-semibold text-gray-800 mb-3">Members</h3>
            <p class="text-[11px] text-gray-500 mb-3">
                Daftar mentor dan mahasiswa yang aktif di thread pada halaman ini.
            </p>

            @if($members->count())
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">
                    @foreach($members as $member)
                        <div class="flex items-center gap-3 bg-blue-50 rounded-2xl px-3 py-2.5">
                            <div class="w-9 h-9 rounded-full bg-white flex items-center justify-center text-[11px] font-semibold text-blue-700">
                                {{ \Illuminate\Support\Str::of($member->name)->split('/\s+/')->map(fn($p) => mb_substr($p,0,1))->implode('') }}
                            </div>
                            <div>
                                <p class="text-xs font-semibold text-gray-800">
                                    {{ $member->name }}
                                </p>
                                <p class="text-[11px] text-gray-500 capitalize">
                                    {{ $member->role ?? 'member' }}
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-xs text-gray-500">
                    Belum ada member yang aktif di thread yang tampil saat ini.
                </p>
            @endif
        </div>
    </div>
</section>

                </main>
                {{-- MODAL BUAT THREAD BARU --}}
<div
    x-show="showCreateModal"
    x-transition.opacity
    class="fixed inset-0 z-40 flex items-center justify-center bg-black/30 backdrop-blur-sm"
    style="display: none;"
>
    <div
        class="bg-white rounded-3xl shadow-2xl max-w-xl w-full mx-4 p-6 md:p-7 relative"
        @click.away="showCreateModal = false; window.location='{{ route('student.forum.index', request()->except('create')) }}'"
    >
        {{-- HEADER MODAL --}}
        <div class="flex items-center justify-between mb-4">
            <div>
                <h2 class="text-lg md:text-xl font-semibold text-gray-900">
                    Buat Thread Baru
                </h2>
                <p class="text-xs md:text-sm text-gray-500">
                    Tulis pertanyaan atau diskusimu, pilih kategori yang sesuai agar mudah ditemukan mentor dan mahasiswa lain.
                </p>
            </div>

            <button
                type="button"
                class="w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center text-gray-500 hover:bg-gray-200"
                @click="showCreateModal = false; window.location='{{ route('student.forum.index', request()->except('create')) }}'"
            >
                ✕
            </button>
        </div>

        <form method="POST" action="{{ route('student.forum.store') }}" class="space-y-4">
            @csrf

            {{-- KATEGORI (dropdown custom, copy dari create.blade) --}}
            @php
                $selectedCategory = null;

                if (old('category_id')) {
                    $selectedCategory = $categories->firstWhere('id', old('category_id'));
                }

                if (! $selectedCategory) {
                    $selectedCategory = $categories->first();
                }
            @endphp

            <div
                x-data="{
                    open: false,
                    selectedId: '{{ $selectedCategory?->id }}',
                    selectedLabel: '{{ $selectedCategory?->name ?? 'Pilih kategori' }}',
                    selectOption(id, label) {
                        this.selectedId  = id;
                        this.selectedLabel = label;
                        this.open = false;
                    }
                }"
                class="relative"
            >
                <input type="hidden" name="category_id" x-model="selectedId">

                <label class="block text-xs font-semibold text-gray-700 mb-1">
                    Kategori
                </label>

                <button
                    type="button"
                    @click="open = !open"
                    @click.outside="open = false"
                    class="w-full flex items-center justify-between px-4 py-2.5
                           rounded-full border border-blue-200 bg-white
                           text-sm text-gray-800 focus:outline-none
                           focus:ring-2 focus:ring-blue-300"
                >
                    <span x-text="selectedLabel"></span>
                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="w-4 h-4 text-gray-400"
                         fill="none" viewBox="0 0 24 24" stroke="currentColor">
                         <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                               d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>

                <div
                    x-show="open"
                    x-transition
                    class="absolute z-50 mt-1 w-full bg-white rounded-2xl shadow-lg border border-blue-100 overflow-hidden"
                >
                    @foreach($categories as $cat)
                        <button
                            type="button"
                            @click="selectOption('{{ $cat->id }}', @js($cat->name))"
                            class="w-full text-left px-4 py-2 text-sm hover:bg-blue-50 flex items-center justify-between"
                        >
                            <span>{{ $cat->name }}</span>
                            <span
                                x-show="selectedId == '{{ $cat->id }}'"
                                class="w-2 h-2 rounded-full bg-blue-500"
                            ></span>
                        </button>
                    @endforeach
                </div>

                @error('category_id')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- JUDUL --}}
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">
                    Judul thread
                </label>
                <input
                    type="text"
                    name="title"
                    value="{{ old('title') }}"
                    required
                    class="w-full rounded-2xl border-gray-200 text-xs md:text-sm focus:ring-blue-300 focus:border-blue-400"
                    placeholder="Contoh: Cara memulai karir sebagai Frontend Developer"
                >
                @error('title')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- BODY --}}
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">
                    Isi thread
                </label>
                <textarea
                    name="body"
                    rows="4"
                    required
                    class="w-full rounded-2xl border-gray-200 text-xs md:text-sm focus:ring-blue-300 focus:border-blue-400"
                    placeholder="Ceritakan latar belakang, masalah yang kamu hadapi, dan detail lain yang perlu diketahui."
                >{{ old('body') }}</textarea>
                @error('body')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="pt-2 flex items-center gap-3 justify-end">
                <button
                    type="button"
                    class="text-xs text-gray-500 hover:text-blue-600"
                    @click="showCreateModal = false; window.location='{{ route('student.forum.index', request()->except('create')) }}'"
                >
                    Batal
                </button>
                <button
                    type="submit"
                    class="px-6 py-2.5 rounded-full bg-blue-500 text-white text-sm font-semibold shadow hover:bg-blue-600"
                >
                    Post Thread
                </button>
            </div>
        </form>
    </div>
</div>

            </div>
        </div>
    </div>
</x-app-layout>
