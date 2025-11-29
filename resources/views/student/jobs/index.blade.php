{{-- resources/views/student/jobs/index.blade.php --}}
<x-app-layout>
    <div class="bg-[#f3f5fb] h-screen">
        <div
            x-data="{ sidebarOpen: false }"
            class="w-full h-full px-4 sm:px-6 lg:px-10 py-4 flex flex-col"
        >
            {{-- TOP BAR: LOGO + SEARCH HELP CENTER --}}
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

                {{-- SEARCH HELP (GLOBAL) + LINK HELP CENTER --}}
                <div class="flex-1 flex items-center justify-end gap-4">
                    <form
                        method="GET"
                        action="{{ route('student.help.index') }}"
                        class="hidden md:block flex-1 max-w-xl"
                    >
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
                                placeholder="Cari bantuan, contoh: tidak bisa login..."
                            >
                        </div>
                    </form>

                    <a href="{{ route('student.help.index') }}"
                       class="text-xs md:text-sm font-semibold text-gray-800 hover:text-blue-600 whitespace-nowrap">
                        Help Center
                    </a>
                </div>
            </div>

            {{-- OVERLAY SIDEBAR (MOBILE) --}}
            <div
                x-show="sidebarOpen"
                x-transition.opacity
                @click="sidebarOpen = false"
                class="fixed inset-0 bg-black/40 z-30 lg:hidden"
            ></div>

            {{-- BODY: SIDEBAR + CONTENT --}}
            <div class="flex gap-6 lg:gap-8 flex-1 overflow-hidden">
                {{-- SIDEBAR KIRI --}}
                @include('student.partials.sidebar')

                {{-- MAIN CONTENT, FULL HEIGHT TANPA SCROLL PAGE --}}
                <main class="flex-1 ml-0 lg:ml-0 flex flex-col overflow-hidden">
                    {{-- FLASH MESSAGE --}}
                    @if(session('success'))
                        <div class="mb-3 bg-green-50 border border-green-200 text-green-700 text-sm px-4 py-2 rounded-2xl">
                            {{ session('success') }}
                        </div>
                    @endif
                    @if(session('error'))
                        <div class="mb-3 bg-red-50 border border-red-200 text-red-700 text-sm px-4 py-2 rounded-2xl">
                            {{ session('error') }}
                        </div>
                    @endif

                    {{-- HEADER --}}
                    <section class="mb-3">
                        <h1 class="text-2xl md:text-3xl font-bold text-gray-900">
                            Jobs
                        </h1>
                        <p class="text-sm text-gray-500">
                            Ayo lihat dan pilih minatmu di sini.
                        </p>
                    </section>

                    {{-- KARTU JOBS: FLEX-1 AGAR NGIKUTI TINGGI, LIST DI DALAM BISA SCROLL KALAU PANJANG --}}
                    <section class="bg-white rounded-3xl shadow-md border border-blue-100 p-5 md:p-6 flex-1 flex flex-col overflow-hidden">
                        {{-- SEARCH BAR JOBS --}}
                        <form
                            method="GET"
                            action="{{ route('student.jobs.index') }}"
                            class="flex items-center gap-3"
                        >
                            <div
                                class="flex items-center bg-[#e7f1ff] rounded-full px-4 py-2 flex-1"
                            >
                                <svg class="w-4 h-4 text-gray-400 mr-2" xmlns="http://www.w3.org/2000/svg"
                                     fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M21 21l-4.35-4.35M10.5 18a7.5 7.5 0 100-15 7.5 7.5 0 000 15z" />
                                </svg>
                                <input
                                    type="text"
                                    name="q"
                                    value="{{ request('q') }}"
                                    placeholder="Cari posisi, perusahaan, atau level..."
                                    class="flex-1 bg-transparent border-none focus:ring-0 text-sm placeholder-gray-500"
                                >
                            </div>
                            <button
                                type="submit"
                                class="px-5 py-2 rounded-full bg-blue-500 text-white text-sm font-semibold shadow hover:bg-blue-600"
                            >
                                Search
                            </button>
                        </form>

                        {{-- LIST JOBS (SCROLL DI DALAM KALAU BANYAK) --}}
                        <div class="mt-4 flex-1 overflow-y-auto pr-1">
                            @if($jobs->count())
                                <div class="grid sm:grid-cols-2 lg:grid-cols-2 xl:grid-cols-3 gap-4 md:gap-5">
                                    @foreach($jobs as $job)
                                        <a
                                            href="{{ route('student.jobs.show', $job) }}"
                                            class="block rounded-3xl overflow-hidden bg-[#e7f1ff] shadow-sm hover:shadow-md transition-shadow"
                                        >
                                            {{-- TOP --}}
                                            <div class="px-4 pt-3 pb-4">
                                                <p class="text-[11px] font-semibold text-blue-700 uppercase tracking-wide mb-1">
                                                    {{ strtoupper($job->company ?? 'VINIX7') }}
                                                </p>
                                                <p class="text-sm md:text-base font-semibold text-gray-900">
                                                    {{ $job->title }}
                                                </p>
                                            </div>
                                            {{-- BOTTOM --}}
                                            <div class="px-4 py-3 bg-blue-500 text-white flex items-center justify-between">
                                                <div>
                                                    <p class="text-[11px] font-semibold uppercase">
                                                        {{ strtoupper($job->level ?? 'Junior') }}
                                                    </p>
                                                    <span class="inline-flex mt-1 px-2 py-0.5 rounded-full bg-blue-600 text-[10px]">
                                                        {{ $job->job_type ?? 'Full Time' }}
                                                    </span>
                                                </div>
                                                <div class="text-right text-[11px] leading-tight">
                                                    @if($job->salary_min && $job->salary_max)
                                                        <p>
                                                            Rp {{ $job->salary_min }}<br>
                                                            s/d Rp {{ $job->salary_max }}
                                                        </p>
                                                    @else
                                                        <p>Negotiable</p>
                                                    @endif
                                                </div>
                                            </div>
                                        </a>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-sm text-gray-500">
                                    Belum ada job aktif.
                                </p>
                            @endif
                        </div>

                        {{-- FOOTER: LINK LAMARAN SAYA + PAGINATION --}}
                        <div class="mt-3 flex items-center justify-between text-xs md:text-sm">
                            <a href="{{ route('student.jobs.applications') }}"
                               class="text-blue-600 hover:underline">
                                Lihat lamaran saya →
                            </a>

                            {{-- kalau mau pakai pagination bawaan --}}
                            @if($jobs->hasPages())
                                <div class="hidden sm:block text-gray-400">
                                    {{ $jobs->links('pagination::tailwind') }}
                                </div>
                            @endif
                        </div>
                    </section>
                </main>
            </div>
        </div>
    </div>
</x-app-layout>
