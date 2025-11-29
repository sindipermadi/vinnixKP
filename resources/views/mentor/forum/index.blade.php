{{-- resources/views/mentor/forum/index.blade.php --}}
<x-app-layout>
    <div class="py-4 bg-[#f3f5fb] min-h-screen">
        <div
            x-data="{ sidebarOpen: false }"
            class="w-full px-4 sm:px-6 lg:px-10"
        >
            {{-- ================= TOP BAR ================= --}}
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

                    {{-- LOGO TEKS --}}
                    <div class="text-lg md:text-xl font-extrabold tracking-wide text-blue-500 whitespace-nowrap">
                        V WORKSHOP
                    </div>
                </div>

                {{-- Search bar global (menuju help center mentor) --}}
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
                            placeholder="Cari artikel bantuan, contoh: atur jadwal mentoring..."
                        >
                    </form>

                    <a href="{{ route('mentor.help.index') }}"
                       class="text-xs md:text-sm text-blue-600 hover:underline">
                        Help Center
                    </a>
                </div>
            </div>

            {{-- OVERLAY MOBILE --}}
            <div
                x-show="sidebarOpen"
                x-transition.opacity
                @click="sidebarOpen = false"
                class="fixed inset-0 bg-black/40 z-30 lg:hidden"
            ></div>

            <div class="flex gap-6 lg:gap-8">
                {{-- SIDEBAR (MENTOR) --}}
                @include('mentor.partials.sidebar')

                {{-- MAIN CONTENT --}}
                <main class="flex-1 ml-0 lg:ml-0 space-y-4">
                    {{-- FLASH SUCCESS --}}
                    @if(session('success'))
                        <div class="bg-green-50 border border-green-200 text-green-700 text-sm px-4 py-3 rounded-2xl">
                            {{ session('success') }}
                        </div>
                    @endif

                    {{-- HEADER --}}
                    <section>
                        <h1 class="text-2xl md:text-3xl font-bold text-gray-900">
                            Forum Diskusi
                        </h1>
                        <p class="text-sm text-gray-500">
                            Tempat kamu berdiskusi dengan student dan mentor lain. Bantu jawab pertanyaan, share insight, dan tandai solusi.
                        </p>
                    </section>

                    {{-- FILTER CARD --}}
                    <section class="bg-white rounded-3xl shadow-md border border-blue-100 p-4 md:p-5">
                        <form method="GET" action="{{ route('mentor.forum.index') }}" class="space-y-3 md:space-y-0 md:flex md:items-end md:gap-4">
                            {{-- Kategori --}}
                            <div class="w-full md:w-1/3">
                                <label class="block text-xs font-semibold text-gray-600 mb-1">
                                    Kategori
                                </label>
                                <select
                                    name="category"
                                    class="w-full rounded-2xl border-gray-200 text-xs md:text-sm px-3 py-2
                                           focus:ring-blue-300 focus:border-blue-400 bg-white"
                                >
                                    <option value="">Semua kategori</option>
                                    @foreach ($categories as $c)
                                        <option value="{{ $c->id }}" {{ request('category') == $c->id ? 'selected' : '' }}>
                                            {{ $c->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Status --}}
                            <div class="w-full md:w-1/4">
                                <label class="block text-xs font-semibold text-gray-600 mb-1">
                                    Status thread
                                </label>
                                <select
                                    name="status"
                                    class="w-full rounded-2xl border-gray-200 text-xs md:text-sm px-3 py-2
                                           focus:ring-blue-300 focus:border-blue-400 bg-white"
                                >
                                    <option value="">Semua status</option>
                                    <option value="open" {{ request('status')=='open' ? 'selected' : '' }}>Open</option>
                                    <option value="solved" {{ request('status')=='solved' ? 'selected' : '' }}>Solved</option>
                                </select>
                            </div>

                            {{-- Search --}}
                            <div class="w-full md:flex-1">
                                <label class="block text-xs font-semibold text-gray-600 mb-1">
                                    Cari judul thread
                                </label>
                                <div class="relative">
                                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                             fill="none" stroke="currentColor" stroke-width="2"
                                             class="w-4 h-4">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M21 21l-4.35-4.35M10.5 18a7.5 7.5 0 100-15 7.5 7.5 0 000 15z" />
                                        </svg>
                                    </span>
                                    <input
                                        type="text"
                                        name="search"
                                        value="{{ request('search') }}"
                                        class="w-full pl-9 pr-3 py-2 rounded-2xl border-gray-200 text-xs md:text-sm
                                               focus:ring-blue-300 focus:border-blue-400"
                                        placeholder="Contoh: Error login, UI/UX portfolio..."
                                    >
                                </div>
                            </div>

                            {{-- Tombol Filter --}}
                            <div class="w-full md:w-auto">
                                <button
                                    type="submit"
                                    class="w-full md:w-auto mt-2 md:mt-0 px-4 py-2 rounded-2xl bg-blue-500 text-white text-xs md:text-sm font-semibold shadow hover:bg-blue-600"
                                >
                                    Terapkan Filter
                                </button>
                            </div>
                        </form>
                    </section>

                    {{-- LIST THREADS --}}
                    <section class="space-y-3">
                        @forelse ($threads as $t)
                            <a href="{{ route('mentor.forum.show', $t->id) }}"
                               class="block bg-white rounded-3xl shadow-sm border border-gray-100 p-4 md:p-5 hover:border-blue-200 hover:shadow-md transition">
                                <div class="flex items-start justify-between gap-3">
                                    <div class="flex-1">
                                        <div class="flex flex-wrap items-center gap-2 mb-1">
                                            {{-- Kategori --}}
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-blue-50 text-[11px] font-semibold text-blue-700">
                                                {{ $t->category->name }}
                                            </span>

                                            {{-- Status --}}
                                            @if($t->status === 'solved')
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-green-50 text-[11px] font-semibold text-green-700">
                                                    Solved
                                                </span>
                                            @else
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-yellow-50 text-[11px] font-semibold text-yellow-700">
                                                    Open
                                                </span>
                                            @endif
                                        </div>

                                        <h2 class="text-sm md:text-base font-semibold text-gray-900 mb-1 line-clamp-2">
                                            {{ $t->title }}
                                        </h2>

                                        <p class="text-xs text-gray-500 line-clamp-2">
                                            {{ \Illuminate\Support\Str::limit($t->body, 130) }}
                                        </p>
                                    </div>

                                    {{-- Info singkat kanan --}}
                                    <div class="text-right text-[11px] text-gray-400 flex-shrink-0">
                                        <p class="font-semibold text-gray-600">
                                            {{ $t->user->name }}
                                        </p>
                                        @if($t->created_at)
                                            <p>
                                                {{ $t->created_at->format('d M Y') }}
                                            </p>
                                        @endif
                                    </div>
                                </div>
                            </a>
                        @empty
                            <div class="bg-white rounded-3xl shadow-sm border border-dashed border-gray-300 p-6 text-center">
                                <p class="text-sm font-semibold text-gray-700 mb-1">
                                    Belum ada thread forum.
                                </p>
                                <p class="text-xs text-gray-500">
                                    Student belum membuat thread diskusi. Nanti kalau ada pertanyaan, thread akan muncul di sini.
                                </p>
                            </div>
                        @endforelse

                        {{-- PAGINATION --}}
                        <div>
                            {{ $threads->links() }}
                        </div>
                    </section>
                </main>
            </div>
        </div>
    </div>
</x-app-layout>
